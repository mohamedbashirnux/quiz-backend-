<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php';

$class_id = $_GET['class_id'] ?? null;

if (!$class_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Class ID is required']);
    exit;
}

// Get all quizzes for this class
$stmt = $conn->prepare("
    SELECT
        q.id AS quiz_id,
        q.title AS quiz_title,
        s.subject_name,
        t.full_name AS teacher_name
    FROM quizzes q
    JOIN subjects s ON q.subject_id = s.id
    JOIN teachers t ON q.teacher_id = t.id
    WHERE q.class_id = ?
    ORDER BY q.created_at DESC
");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$quiz_result = $stmt->get_result();

$quizzes = [];
while ($quiz = $quiz_result->fetch_assoc()) {
    $quiz_id = $quiz['quiz_id'];
    // Get questions for this quiz (INCLUDE marks!)
    $qstmt = $conn->prepare("SELECT id, question_text, question_type, marks FROM questions WHERE quiz_id = ?");
    $qstmt->bind_param("i", $quiz_id);
    $qstmt->execute();
    $questions_result = $qstmt->get_result();
    $questions = [];
    while ($q = $questions_result->fetch_assoc()) {
        $question_id = $q['id'];
        // Get options for this question
        $ostmt = $conn->prepare("SELECT id, option_text FROM options WHERE question_id = ?");
        $ostmt->bind_param("i", $question_id);
        $ostmt->execute();
        $options_result = $ostmt->get_result();
        $options = [];
        while ($opt = $options_result->fetch_assoc()) {
            $options[] = $opt;
        }
        $ostmt->close();
        $q['options'] = $options;
        $questions[] = $q;
    }
    $qstmt->close();
    $quiz['questions'] = $questions;
    $quizzes[] = $quiz;
}
$stmt->close();
$conn->close();

echo json_encode(['quizzes' => $quizzes]);
?>