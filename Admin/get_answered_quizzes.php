<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);
$quiz_id = $data['quiz_id'] ?? null;
$student_id = $data['student_id'] ?? null;

if (!$quiz_id || !$student_id) {
    http_response_code(400);
    echo json_encode(['error' => 'quiz_id and student_id are required']);
    exit;
}

// Get quiz title
$qstmt = $conn->prepare("SELECT title FROM quizzes WHERE id = ?");
$qstmt->bind_param("i", $quiz_id);
$qstmt->execute();
$qstmt->bind_result($quiz_title);
$qstmt->fetch();
$qstmt->close();

// Get all questions for this quiz
$questions_stmt = $conn->prepare("SELECT id, question_text, question_type, marks FROM questions WHERE quiz_id = ?");
$questions_stmt->bind_param("i", $quiz_id);
$questions_stmt->execute();
$questions_result = $questions_stmt->get_result();

$questions = [];
$total_score = 0;

while ($q = $questions_result->fetch_assoc()) {
    $question_id = $q['id'];

    // Get options for this question
    $options_stmt = $conn->prepare("SELECT id, option_text FROM options WHERE question_id = ?");
    $options_stmt->bind_param("i", $question_id);
    $options_stmt->execute();
    $options_result = $options_stmt->get_result();
    $options = [];
    while ($opt = $options_result->fetch_assoc()) {
        $options[] = $opt;
    }
    $options_stmt->close();

    // Get student's answer for this question
    $ans_stmt = $conn->prepare("SELECT selected_answer, is_correct FROM student_answers WHERE student_id = ? AND quiz_id = ? AND question_id = ?");
    $ans_stmt->bind_param("iii", $student_id, $quiz_id, $question_id); // <-- CHANGED "sii" to "iii"
    $ans_stmt->execute();
    $ans_stmt->bind_result($selected_answer, $is_correct);
    $answered = $ans_stmt->fetch();
    $ans_stmt->close();

    $student_answer = null;
    $is_correct_val = null;
    if ($answered) {
        $student_answer = $selected_answer;
        $is_correct_val = $is_correct;
        if ($is_correct == 1) {
            $total_score += $q['marks'];
        }
    }

    $questions[] = [
        'id' => $question_id,
        'question_text' => $q['question_text'],
        'question_type' => $q['question_type'],
        'marks' => $q['marks'],
        'options' => $options,
        'student_answer' => $student_answer,
        'is_correct' => $is_correct_val,
    ];
}
$questions_stmt->close();

echo json_encode([
    'quiz_title' => $quiz_title,
    'questions' => $questions,
    'total_score' => $total_score
]);
$conn->close();
?>