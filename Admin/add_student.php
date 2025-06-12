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

// Get raw input
$input = file_get_contents('php://input');
if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "No input data received"]);
    exit;
}

$data = json_decode($input, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON data: " . json_last_error_msg()]);
    exit;
}

// Extract data
$student_id = $data['student_id'] ?? 0;
$full_name = $data['full_name'] ?? '';
$department_name = $data['department_name'] ?? '';
$class_name = $data['class_name'] ?? '';

if ($student_id <= 0 || empty($full_name) || empty($department_name) || empty($class_name)) {
    http_response_code(400);
    echo json_encode(["error" => "Student ID, full name, department name, and class name are required"]);
    exit;
}

try {
    // Check if student ID already exists
    $stmt = $conn->prepare("SELECT student_id FROM Students WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(["error" => "Student ID already exists"]);
        exit;
    }
    $stmt->close();

    // Insert new student
    $stmt = $conn->prepare("INSERT INTO Students (student_id, full_name, department_name, class_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $student_id, $full_name, $department_name, $class_name);
    $stmt->execute();

    http_response_code(201);
    echo json_encode([
        "message" => "Student created successfully",
        "student_id" => $student_id
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>
