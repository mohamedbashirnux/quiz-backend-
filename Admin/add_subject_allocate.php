<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

// Debug log function
function debug_log($message) {
    error_log("[DEBUG] " . print_r($message, true));
}

// Get JSON input
$input = file_get_contents('php://input');
debug_log("Received input: " . $input);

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

debug_log("Parsed data: " . print_r($data, true));

// Get values
$teacher_id = $data['teacher_id'] ?? '';
$full_name = $data['full_name'] ?? '';
$department_name = $data['department_name'] ?? '';
$class_name = $data['class_name'] ?? '';
$subject_id = $data['subject_id'] ?? '';

// Validate input
if (empty($teacher_id) || empty($full_name) || empty($department_name) || empty($class_name) || empty($subject_id)) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

try {
    // Check if assignment already exists
    $check_sql = "
        SELECT id FROM assign_teacher 
        WHERE teacher_id = ? AND subject_id = ? AND department_name = ? AND class_name = ?
    ";
    debug_log("Check SQL: " . $check_sql);
    debug_log("Parameters: teacher_id=$teacher_id, subject_id=$subject_id, department_name=$department_name, class_name=$class_name");

    $check = $conn->prepare($check_sql);
    if (!$check) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $check->bind_param("iiss", $teacher_id, $subject_id, $department_name, $class_name);
    if (!$check->execute()) {
        throw new Exception("Execute failed: " . $check->error);
    }

    $result = $check->get_result();
    if ($result->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["error" => "Teacher is already assigned to this subject in this class and department"]);
        $check->close();
        exit;
    }
    $check->close();

    // Insert the new assignment
    $insert_sql = "
        INSERT INTO assign_teacher (teacher_id, full_name, department_name, class_name, subject_id) 
        VALUES (?, ?, ?, ?, ?)
    ";
    debug_log("Insert SQL: " . $insert_sql);

    $stmt = $conn->prepare($insert_sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("isssi", $teacher_id, $full_name, $department_name, $class_name, $subject_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $assign_id = $conn->insert_id;
    debug_log("Assignment created with ID: " . $assign_id);

    http_response_code(201);
    echo json_encode([
        "message" => "Teacher assigned successfully",
        "assign_id" => $assign_id
    ]);

} catch (Exception $e) {
    debug_log("Error occurred: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?> 