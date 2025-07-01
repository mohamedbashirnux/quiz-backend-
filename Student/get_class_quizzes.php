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
$class_id = $data['class_id'] ?? '';

if (empty($class_id)) {
    http_response_code(400);
    echo json_encode(["error" => "Class ID is required"]);
    exit;
}

$sql = "SELECT quizzes.id, quizzes.title, quizzes.time_duration, quizzes.created_at, subjects.subject_name
        FROM quizzes
        INNER JOIN subjects ON quizzes.subject_id = subjects.id
        WHERE subjects.class_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();

$quizzes = [];
while ($row = $result->fetch_assoc()) {
    $quizzes[] = $row;
}

echo json_encode($quizzes);

$stmt->close();
$conn->close();
?>