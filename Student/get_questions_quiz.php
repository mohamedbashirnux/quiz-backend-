<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php'; // adjust path as needed

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

// --- 1. SUBMIT ANSWERS LOGIC ---
if (isset($data['student_id'], $data['quiz_id'], $data['answers'])) {
    $student_id = intval($data['student_id']);
    $quiz_id = intval($data['quiz_id']);
    $answers = $data['answers'];

    // Check for existing answers (prevent duplicate submissions)
    $check_stmt = $conn->prepare(
        "SELECT COUNT(*) as cnt FROM student_answers WHERE student_id = ? AND quiz_id = ?"
    );
    $check_stmt->bind_param("ii", $student_id, $quiz_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $row = $check_result->fetch_assoc();
    $check_stmt->close();

    if ($row['cnt'] > 0) {
        echo json_encode(['success' => false, 'error' => 'You have already submitted answers for this quiz.']);
        exit;
    }

    // Insert answers and calculate marks
    foreach ($answers as $ans) {
        $question_id = intval($ans['question_id']);
        $option_id = isset($ans['option_id']) ? intval($ans['option_id']) : null;
        $answer_text = isset($ans['answer_text']) ? $ans['answer_text'] : null;
        $marks_earned = 0;

        // Get question type and marks
        $q_stmt = $conn->prepare("SELECT question_type, marks FROM questions WHERE id = ?");
        $q_stmt->bind_param("i", $question_id);
        $q_stmt->execute();
        $q_result = $q_stmt->get_result();
        $q_row = $q_result->fetch_assoc();
        $q_stmt->close();

        if ($q_row) {
            if ($q_row['question_type'] === 'multiple_choice' || $q_row['question_type'] === 'true_false') {
                // Check if selected option is correct
                if ($option_id) {
                    $opt_stmt = $conn->prepare("SELECT is_correct FROM options WHERE id = ?");
                    $opt_stmt->bind_param("i", $option_id);
                    $opt_stmt->execute();
                    $opt_result = $opt_stmt->get_result();
                    $opt_row = $opt_result->fetch_assoc();
                    $opt_stmt->close();
                    if ($opt_row && $opt_row['is_correct'] == 1) {
                        $marks_earned = $q_row['marks'];
                    }
                }
            } else if ($q_row['question_type'] === 'short_answer') {
                // For short answer, you can add auto-grading logic here if needed
                $marks_earned = 0; // Or leave for manual grading
            }
        }

        $stmt = $conn->prepare(
            "INSERT INTO student_answers (student_id, quiz_id, question_id, option_id, answer_text, marks_earned) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "iiiisi",
            $student_id,
            $quiz_id,
            $question_id,
            $option_id,
            $answer_text,
            $marks_earned
        );
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(['success' => true]);
    exit;
}

// --- 2. SHOW QUIZZES/QUESTIONS LOGIC ---
if (!isset($data['class_id'])) {
    echo json_encode(['error' => 'class_id required']);
    exit;
}

$class_id = intval($data['class_id']);

// Get all quizzes for this class
$quiz_stmt = $conn->prepare("SELECT quizzes.id, quizzes.title, quizzes.time_duration, subjects.subject_name FROM quizzes JOIN subjects ON quizzes.subject_id = subjects.id WHERE quizzes.subject_id IN (SELECT id FROM subjects WHERE class_id = ?)");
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
        // Get options if needed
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
?>