<?php
// Enable CORS for Flutter frontend
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

// Get the input values
$teacher_id = $data['teacher_id'] ?? '';
$education_level_id = $data['education_level_id'] ?? '';
$class_id = $data['class_id'] ?? '';
$subject_id = $data['subject_id'] ?? '';

// Validate all fields
if (!$teacher_id || !$education_level_id || !$class_id || !$subject_id) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

// Step 1: Check if the class belongs to the education level
$stmt = $conn->prepare("SELECT id FROM classes WHERE id = ? AND education_level_id = ?");
$stmt->bind_param("ii", $class_id, $education_level_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid class for selected education level"]);
    exit;
}
$stmt->close();

// Step 2: Check if the subject belongs to the selected class
$stmt = $conn->prepare("SELECT id FROM subjects WHERE id = ? AND class_id = ?");
$stmt->bind_param("ii", $subject_id, $class_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid subject for selected class"]);
    exit;
}
$stmt->close();

// Step 3: Check if the same assignment already exists
$stmt = $conn->prepare("SELECT id FROM allocate_teacher_subject WHERE teacher_id = ? AND subject_id = ? AND class_id = ? AND education_level_id = ?");
$stmt->bind_param("iiii", $teacher_id, $subject_id, $class_id, $education_level_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["error" => "This teacher is already assigned to this subject in this class/level"]);
    exit;
}
$stmt->close();

// Step 4: Insert new allocation
$stmt = $conn->prepare("INSERT INTO allocate_teacher_subject (teacher_id, subject_id, class_id, education_level_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiii", $teacher_id, $subject_id, $class_id, $education_level_id);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Teacher assigned to subject successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
