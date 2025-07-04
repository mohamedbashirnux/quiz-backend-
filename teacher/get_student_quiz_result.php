<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['student_id'], $data['quiz_id'])) {
    echo json_encode(['error' => 'student_id and quiz_id required']);
    exit;
}

$student_id = intval($data['student_id']);
$quiz_id = intval($data['quiz_id']);

// Get all questions for the quiz
$q_stmt = $conn->prepare("SELECT id, question_text, question_type, marks FROM questions WHERE quiz_id = ?");
$q_stmt->bind_param("i", $quiz_id);
$q_stmt->execute();
$q_result = $q_stmt->get_result();

$questions = [];
while ($q = $q_result->fetch_assoc()) {
    $question_id = $q['id'];

    // Get all options for the question
    $options = [];
    if ($q['question_type'] === 'multiple_choice' || $q['question_type'] === 'true_false') {
        $opt_stmt = $conn->prepare("SELECT id, option_text, is_correct FROM options WHERE question_id = ?");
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
    'questions' => $questions,
    'total_earned' => $total_earned,
    'total_possible' => $total_possible
]);
?>