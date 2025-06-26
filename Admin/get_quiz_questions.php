<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../connection/conn.php';

$quiz_id = $_GET['quiz_id'] ?? null;

if (!$quiz_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Quiz ID is required']);
    exit;
}

// Fetch questions for the quiz
$stmt = $conn->prepare("SELECT id, question_text, question_type FROM questions WHERE quiz_id = ?");
$stmt->bind_param("i", $quiz_id);
$stmt->execute();
$questions_result = $stmt->get_result();

$questions = [];
while ($q = $questions_result->fetch_assoc()) {
    $question_id = $q['id'];
    // Fetch options for each question
    $opt_stmt = $conn->prepare("SELECT id, option_text FROM options WHERE question_id = ?");
    $opt_stmt->bind_param("i", $question_id);
    $opt_stmt->execute();
    $options_result = $opt_stmt->get_result();
    $options = [];
    while ($opt = $options_result->fetch_assoc()) {
        $options[] = $opt;
    }
    $opt_stmt->close();

    $q['options'] = $options;
    $questions[] = $q;
}
$stmt->close();
$conn->close();

echo json_encode(['questions' => $questions]);
?>