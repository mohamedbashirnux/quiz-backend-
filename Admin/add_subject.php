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

$subject_name = $data['subject_name'] ?? '';
$department_name = $data['department_name'] ?? '';
$class_name = $data['class_name'] ?? '';

// Check required fields
if (empty($subject_name) || empty($department_name) || empty($class_name)) {
    http_response_code(400);
    echo json_encode(["error" => "Subject name, department name, and class name are required"]);
    exit;
}

try {
    // Check if subject already exists with same name, department, and class
    $check = $conn->prepare("SELECT subject_id FROM Subjects WHERE subject_name = ? AND department_name = ? AND class_name = ?");
    if (!$check) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $check->bind_param("sss", $subject_name, $department_name, $class_name);
    if (!$check->execute()) {
        throw new Exception("Execute failed: " . $check->error);
    }

    $result = $check->get_result();
    if ($result->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["error" => "Subject already exists in this department and class"]);
        $check->close();
        exit;
    }
    $check->close();

    // Insert the new subject
    $stmt = $conn->prepare("INSERT INTO Subjects (subject_name, department_name, class_name) VALUES (?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $subject_name, $department_name, $class_name);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    http_response_code(201);
    echo json_encode([
        "message" => "Subject created successfully",
        "subject_id" => $conn->insert_id
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>
