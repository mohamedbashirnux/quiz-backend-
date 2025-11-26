<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

// --- 1. GET TEACHER'S SUBJECTS ---
if (isset($data['teacher_id']) && isset($data['get_subjects'])) {
    $teacher_id = intval($data['teacher_id']);
    
    $subjects_stmt = $conn->prepare("
        SELECT DISTINCT s.id, s.subject_name
        FROM subjects s
        JOIN allocate_teacher_subject ats ON s.id = ats.subject_id
        WHERE ats.teacher_id = ?
        ORDER BY s.subject_name
    ");
    $subjects_stmt->bind_param("i", $teacher_id);
    $subjects_stmt->execute();
    $subjects_result = $subjects_stmt->get_result();

    $subjects = [];
    while ($subject = $subjects_result->fetch_assoc()) {
        $subjects[] = $subject;
    }
    $subjects_stmt->close();

    echo json_encode(['subjects' => $subjects]);
    exit;
}

// --- 2. GET QUIZZES FOR SUBJECT ---
if (isset($data['teacher_id'], $data['subject_id'])) {
    $teacher_id = intval($data['teacher_id']);
    $subject_id = intval($data['subject_id']);
    
    // Verify teacher teaches this subject
    $check_stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM allocate_teacher_subject WHERE teacher_id = ? AND subject_id = ?");
    $check_stmt->bind_param("ii", $teacher_id, $subject_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result()->fetch_assoc();
    $check_stmt->close();
    
    if ($check_result['cnt'] == 0) {
        echo json_encode(['error' => 'Not authorized to access this subject']);
        exit;
    }
    
    $quizzes_stmt = $conn->prepare("
        SELECT q.id, q.title, q.time_duration, q.created_at
        FROM quizzes q
        WHERE q.teacher_id = ? AND q.subject_id = ?
        ORDER BY q.created_at DESC
    ");
    $quizzes_stmt->bind_param("ii", $teacher_id, $subject_id);
    $quizzes_stmt->execute();
    $quizzes_result = $quizzes_stmt->get_result();

    $quizzes = [];
    while ($quiz = $quizzes_result->fetch_assoc()) {
        $quizzes[] = $quiz;
    }
    $quizzes_stmt->close();

    echo json_encode(['quizzes' => $quizzes]);
    exit;
}

// --- 3. GET STUDENT QUIZ RESULT ---
if (isset($data['teacher_id'], $data['student_id'], $data['quiz_id'])) {
    $teacher_id = intval($data['teacher_id']);
    $student_id_number = intval($data['student_id']); // student_id field (3920)
    $quiz_id = intval($data['quiz_id']);
    
    // Get the actual student.id
    $student_lookup = $conn->prepare("SELECT id, full_name, class_id FROM students WHERE student_id = ?");
    $student_lookup->bind_param("i", $student_id_number);
    $student_lookup->execute();
    $student_result = $student_lookup->get_result();
    
    if ($student_result->num_rows === 0) {
        echo json_encode(['error' => 'Student not found']);
        exit;
    }
    
    $student_row = $student_result->fetch_assoc();
    $student_id = $student_row['id'];
    $student_name = $student_row['full_name'];
    $class_id = $student_row['class_id'];
    $student_lookup->close();

    // Verify this quiz belongs to the teacher
    $quiz_check = $conn->prepare("SELECT q.title, s.subject_name FROM quizzes q JOIN subjects s ON q.subject_id = s.id WHERE q.id = ? AND q.teacher_id = ?");
    $quiz_check->bind_param("ii", $quiz_id, $teacher_id);
    $quiz_check->execute();
    $quiz_result = $quiz_check->get_result();
    
    if ($quiz_result->num_rows === 0) {
        echo json_encode(['error' => 'Quiz not found or not authorized']);
        exit;
    }
    
    $quiz_info = $quiz_result->fetch_assoc();
    $quiz_check->close();

    // Get all questions for the quiz
    $q_stmt = $conn->prepare("SELECT id, question_text, question_type, marks FROM questions WHERE quiz_id = ? ORDER BY id");
    $q_stmt->bind_param("i", $quiz_id);
    $q_stmt->execute();
    $q_result = $q_stmt->get_result();

    $questions = [];
    while ($q = $q_result->fetch_assoc()) {
        $question_id = $q['id'];

        // Get all options for the question
        $options = [];
        if ($q['question_type'] === 'multiple_choice' || $q['question_type'] === 'true_false') {
            $opt_stmt = $conn->prepare("SELECT id, option_text, is_correct FROM options WHERE question_id = ? ORDER BY id");
            $opt_stmt->bind_param("i", $question_id);
            $opt_stmt->execute();
            $opt_result = $opt_stmt->get_result();
            while ($opt = $opt_result->fetch_assoc()) {
                $options[] = $opt;
            }
            $opt_stmt->close();
        }

        // Get student's answer for this question
        $ans_stmt = $conn->prepare("SELECT option_id, answer_text, marks_earned FROM student_answers WHERE student_id = ? AND quiz_id = ? AND question_id = ?");
        $ans_stmt->bind_param("iii", $student_id, $quiz_id, $question_id);
        $ans_stmt->execute();
        $ans_result = $ans_stmt->get_result();
        $student_answer = $ans_result->fetch_assoc();
        $ans_stmt->close();

        $q['options'] = $options;
        $q['student_option_id'] = $student_answer['option_id'] ?? null;
        $q['student_answer_text'] = $student_answer['answer_text'] ?? null;
        $q['marks_earned'] = $student_answer['marks_earned'] ?? 0;

        $questions[] = $q;
    }
    $q_stmt->close();

    // Calculate total marks earned and total possible
    $total_earned = 0;
    $total_possible = 0;
    foreach ($questions as $q) {
        $total_earned += intval($q['marks_earned']);
        $total_possible += intval($q['marks']);
    }

    echo json_encode([
        'student_info' => [
            'student_id' => $student_id_number,
            'full_name' => $student_name,
            'class_id' => $class_id
        ],
        'quiz_info' => [
            'id' => $quiz_id,
            'title' => $quiz_info['title'],
            'subject_name' => $quiz_info['subject_name']
        ],
        'questions' => $questions,
        'total_earned' => $total_earned,
        'total_possible' => $total_possible,
        'percentage' => $total_possible > 0 ? round(($total_earned / $total_possible) * 100, 2) : 0
    ]);
    exit;
}

// Invalid request
echo json_encode(['error' => 'Invalid request']);
?> 