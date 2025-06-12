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

// Add error handling for JSON decode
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

$teacher_id = $data['teacher_id'] ?? 0;
$full_name = $data['full_name'] ?? '';
$password = $data['password'] ?? '';

if ($teacher_id <= 0 || empty($full_name) || empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Teacher ID, full name, and password are required"]);
    exit;
}

try {
    // Check if teacher_id exists
    $stmt = $conn->prepare("SELECT teacher_id FROM Teachers WHERE teacher_id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $teacher_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(["error" => "Teacher ID already exists"]);
        exit;
    }
    $stmt->close();

    // Create new teacher
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO Teachers (teacher_id, full_name, password) VALUES (?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("iss", $teacher_id, $full_name, $hashed_password);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    http_response_code(201);
    echo json_encode([
        "message" => "Teacher created successfully",
        "teacher_id" => $teacher_id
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