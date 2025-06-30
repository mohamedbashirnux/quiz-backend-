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

$title = $data['title'] ?? '';
$time_duration = isset($data['time_duration']) ? (int)$data['time_duration'] : 0;
$teacher_id = isset($data['teacher_id']) ? (int)$data['teacher_id'] : 0;
$subject_id = isset($data['subject_id']) ? (int)$data['subject_id'] : 0;

if (empty($title) || empty($time_duration) || empty($teacher_id) || empty($subject_id)) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO quizzes (title, time_duration, teacher_id, subject_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siii", $title, $time_duration, $teacher_id, $subject_id);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Quiz created successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to create quiz", "details" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>