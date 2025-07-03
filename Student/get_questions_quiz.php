<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php';// adjust path as needed

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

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