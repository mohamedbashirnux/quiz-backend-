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

// Get all subjects assigned to this teacher
$sql = "SELECT 
            subjects.id, 
            subjects.subject_name
        FROM 
            allocate_teacher_subject
        INNER JOIN subjects ON allocate_teacher_subject.subject_id = subjects.id
        WHERE allocate_teacher_subject.teacher_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

echo json_encode($subjects);

$stmt->close();
$conn->close();
?>