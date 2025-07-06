<?php
// Enable CORS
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

// --- 1. SUBMIT ANSWERS ---
if (isset($data['student_id'], $data['quiz_id'], $data['answers'])) {
    $student_id_number = intval($data['student_id']); // This is the student_id field (3920)
    $quiz_id = intval($data['quiz_id']);
    $answers = $data['answers'];

    // First, get the actual student.id from students table using student_id
    $student_lookup = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $student_lookup->bind_param("i", $student_id_number);
    $student_lookup->execute();
    $student_result = $student_lookup->get_result();
    
    if ($student_result->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Student not found']);
        exit;
    }
    
    $student_row = $student_result->fetch_assoc();
    $student_id = $student_row['id']; // This is the actual id (5 or 6) for foreign key
    $student_lookup->close();

    // Check for duplicate submission
    $check = $conn->prepare("SELECT COUNT(*) as cnt FROM student_answers WHERE student_id = ? AND quiz_id = ?");
    $check->bind_param("ii", $student_id, $quiz_id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    $check->close();

    if ($result['cnt'] > 0) {
        echo json_encode(['success' => false, 'error' => 'Already submitted answers for this quiz']);
        exit;
    }

    // Insert answers and calculate marks
    foreach ($answers as $ans) {
        $question_id = intval($ans['question_id']);
        $option_id = isset($ans['option_id']) ? intval($ans['option_id']) : null;
        $answer_text = isset($ans['answer_text']) ? $ans['answer_text'] : null;
        $marks_earned = 0;

        // Get question marks
        $q_stmt = $conn->prepare("SELECT marks FROM questions WHERE id = ?");
        $q_stmt->bind_param("i", $question_id);
        $q_stmt->execute();
        $q_result = $q_stmt->get_result()->fetch_assoc();
        $q_stmt->close();

        // Check if selected option is correct
        if ($option_id && $q_result) {
            $opt_stmt = $conn->prepare("SELECT is_correct FROM options WHERE id = ?");
            $opt_stmt->bind_param("i", $option_id);
            $opt_stmt->execute();
            $opt_result = $opt_stmt->get_result()->fetch_assoc();
            $opt_stmt->close();
            
            if ($opt_result && $opt_result['is_correct'] == 1) {
                $marks_earned = $q_result['marks'];
            }
        }

        // Insert answer
        $stmt = $conn->prepare("INSERT INTO student_answers (student_id, quiz_id, question_id, option_id, answer_text, marks_earned, answered_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("iiiisi", $student_id, $quiz_id, $question_id, $option_id, $answer_text, $marks_earned);
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(['success' => true, 'message' => 'Answers submitted successfully']);
    exit;
}

// --- 2. GET QUIZZES FOR CLASS ---
if (isset($data['class_id'])) {
    $class_id = intval($data['class_id']);
    
    $quiz_stmt = $conn->prepare("
        SELECT q.id, q.title, q.time_duration, s.subject_name, t.full_name AS teacher_name
        FROM quizzes q
        JOIN subjects s ON q.subject_id = s.id
        JOIN teachers t ON q.teacher_id = t.id
        WHERE s.class_id = ?
    ");
    $quiz_stmt->bind_param("i", $class_id);
    $quiz_stmt->execute();
    $quiz_result = $quiz_stmt->get_result();

    $quizzes = [];
    while ($quiz = $quiz_result->fetch_assoc()) {
        $quiz_id = $quiz['id'];
        
        // Get questions for this quiz
        $questions_stmt = $conn->prepare("SELECT id, question_text, question_type, marks FROM questions WHERE quiz_id = ?");
        $questions_stmt->bind_param("i", $quiz_id);
        $questions_stmt->execute();
        $questions_result = $questions_stmt->get_result();

        $questions = [];
        while ($q = $questions_result->fetch_assoc()) {
            $q_id = $q['id'];
            
            // Get options for multiple choice and true/false
            if ($q['question_type'] === 'multiple_choice' || $q['question_type'] === 'true_false') {
                $opt_stmt = $conn->prepare("SELECT id, option_text FROM options WHERE question_id = ?");
                $opt_stmt->bind_param("i", $q_id);
                $opt_stmt->execute();
                $opt_result = $opt_stmt->get_result();
                $options = [];
                while ($opt = $opt_result->fetch_assoc()) {
                    $options[] = $opt;
                }
                $q['options'] = $options;
                $opt_stmt->close();
            }
            $questions[] = $q;
        }
        $questions_stmt->close();
        
        $quiz['questions'] = $questions;
        $quizzes[] = $quiz;
    }
    $quiz_stmt->close();

    echo json_encode($quizzes);
    exit;
}

// Invalid request
echo json_encode(['error' => 'Invalid request. Send class_id to get quizzes or student_id, quiz_id, answers to submit']);
?> 