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
$teacher_id = $data['teacher_id'] ?? '';

if (empty($teacher_id)) {
    http_response_code(400);
    echo json_encode(["error" => "Teacher ID is required"]);
    exit;
}

$sql = "SELECT quizzes.id, quizzes.title, quizzes.time_duration, quizzes.subject_id, subjects.subject_name
        FROM quizzes
        INNER JOIN subjects ON quizzes.subject_id = subjects.id
        WHERE quizzes.teacher_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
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