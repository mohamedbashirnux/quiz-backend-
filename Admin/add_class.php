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

$class_name = $data['class_name'] ?? '';
$department_name = $data['department_name'] ?? '';

if (empty($class_name) || empty($department_name)) {
    http_response_code(400);
    echo json_encode(["error" => "Class name and department name are required"]);
    exit;
}

try {
    // Check if department exists
    $stmt = $conn->prepare("SELECT department_id FROM Departments WHERE department_name = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("s", $department_name);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        http_response_code(400);
        echo json_encode(["error" => "Department does not exist"]);
        exit;
    }
    $stmt->close();

    // Check if class exists
    $stmt = $conn->prepare("SELECT class_id FROM Classes WHERE class_name = ? AND department_name = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ss", $class_name, $department_name);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(["error" => "Class already exists in this department"]);
        exit;
    }
    $stmt->close();

    // Create new class
    $stmt = $conn->prepare("INSERT INTO Classes (class_name, department_name) VALUES (?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ss", $class_name, $department_name);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    http_response_code(201);
    echo json_encode([
        "message" => "Class created successfully",
        "class_id" => $conn->insert_id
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