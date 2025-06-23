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
$education_level_id = $data['education_level_id'] ?? '';
$class_id = $data['class_id'] ?? '';
$subject_id = $data['subject_id'] ?? '';

// Validate
if (!$teacher_id || !$education_level_id || !$class_id || !$subject_id) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

// Check if class belongs to level
$stmt = $conn->prepare("SELECT id FROM classes WHERE id = ? AND education_level_id = ?");
$stmt->bind_param("ii", $class_id, $education_level_id);
$stmt->execute();
$check = $stmt->get_result();
if ($check->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Class doesn't belong to that education level"]);
    exit;
}
$stmt->close();

// Check if already allocated
$stmt = $conn->prepare("SELECT id FROM allocate_teacher_subject WHERE teacher_id = ? AND subject_id = ? AND class_id = ? AND education_level_id = ?");
$stmt->bind_param("iiii", $teacher_id, $subject_id, $class_id, $education_level_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["error" => "This teacher already teaches this subject in this class/level"]);
    exit;
}
$stmt->close();

// Insert
$stmt = $conn->prepare("INSERT INTO allocate_teacher_subject (teacher_id, subject_id, class_id, education_level_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiii", $teacher_id, $subject_id, $class_id, $education_level_id);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Teacher successfully allocated to subject"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "DB Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
