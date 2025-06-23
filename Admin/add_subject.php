<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$education_level_id = $data['education_level_id'] ?? '';
$class_id = $data['class_id'] ?? '';
$subject_name = $data['subject_name'] ?? '';

// Validate input
if (empty($education_level_id) || empty($class_id) || empty($subject_name)) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

// Step 1: Check if class belongs to education level
$stmt = $conn->prepare("SELECT id FROM classes WHERE id = ? AND education_level_id = ?");
$stmt->bind_param("ii", $class_id, $education_level_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid class for the selected education level"]);
    exit;
}
$stmt->close();

// Step 2: Check if subject already exists in same class
$stmt = $conn->prepare("SELECT id FROM subjects WHERE subject_name = ? AND class_id = ?");
$stmt->bind_param("si", $subject_name, $class_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(400);
    echo json_encode(["error" => "This subject already exists for this class and education level"]);
    exit;
}
$stmt->close();

// Step 3: Insert subject
$stmt = $conn->prepare("INSERT INTO subjects (subject_name, class_id) VALUES (?, ?)");
$stmt->bind_param("si", $subject_name, $class_id);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        "message" => "Subject added successfully",
        "subject_id" => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
