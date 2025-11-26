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

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$class_id = $data['class_id'] ?? '';
$subject_name = $data['subject_name'] ?? '';

// Validate input
if (empty($class_id) || empty($subject_name)) {
    http_response_code(400);
    echo json_encode(["error" => "Subject name and class are required"]);
    exit;
}

try {
    // Check if subject already exists in same class
    $stmt = $conn->prepare("SELECT id FROM subjects WHERE subject_name = ? AND class_id = ?");
    $stmt->bind_param("si", $subject_name, $class_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(["error" => "This subject already exists for this class"]);
        exit;
    }
    $stmt->close();

    // Insert subject
    $stmt = $conn->prepare("INSERT INTO subjects (subject_name, class_id) VALUES (?, ?)");
    $stmt->bind_param("si", $subject_name, $class_id);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            "message" => "Subject added successfully",
            "subject_id" => $conn->insert_id
        ]);
    } else {
        throw new Exception($stmt->error);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>