<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Input data
$education_level_id = $data['education_level_id'] ?? '';
$class_id = $data['class_id'] ?? '';
$student_id = $data['student_id'] ?? '';
$full_name = $data['full_name'] ?? '';
$gender = $data['gender'] ?? '';
$dob = $data['date_of_birth'] ?? null;
$parent_phone = $data['parent_phone'] ?? '';

// Validate
if (empty($education_level_id) || empty($class_id) || empty($student_id) || empty($full_name) || empty($gender)) {
    http_response_code(400);
    echo json_encode(["error" => "Required fields missing"]);
    exit;
}

// Check if class belongs to education level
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

// Check duplicate student_id
$stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    http_response_code(400);
    echo json_encode(["error" => "Student ID already exists"]);
    exit;
}
$stmt->close();

// Insert student
$stmt = $conn->prepare("INSERT INTO students (student_id, full_name, gender, date_of_birth, parent_phone, class_id)
                        VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $student_id, $full_name, $gender, $dob, $parent_phone, $class_id);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Student added successfully", "student_db_id" => $conn->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "DB Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
