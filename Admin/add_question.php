<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

$quiz_id = $data['quiz_id'] ?? null;
$question_text = $data['question_text'] ?? '';
$question_type = $data['question_type'] ?? '';
$marks = $data['marks'] ?? null;
$options = $data['options'] ?? [];

if (!$quiz_id || !$question_text || !$question_type || !$marks) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

// Insert the question
$stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, question_type, marks) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $quiz_id, $question_text, $question_type, $marks);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to insert question"]);
    exit;
}
$question_id = $stmt->insert_id;
$stmt->close();

// For multiple_choice and true_false, insert options
if (($question_type === 'multiple_choice' || $question_type === 'true_false') && is_array($options)) {
    $stmt = $conn->prepare("INSERT INTO options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
    foreach ($options as $opt) {
        $option_text = $opt['option_text'];
        $is_correct = !empty($opt['is_correct']) ? 1 : 0;
        $stmt->bind_param("isi", $question_id, $option_text, $is_correct);
        $stmt->execute();
    }
    $stmt->close();
}

http_response_code(201);
echo json_encode(["message" => "Question added successfully", "question_id" => $question_id]);
$conn->close();
?>