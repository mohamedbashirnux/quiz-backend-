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

// Get input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$class_name = $data['class_name'] ?? '';
$education_level = $data['education_level'] ?? '';

if (empty($class_name) || empty($education_level)) {
    http_response_code(400);
    echo json_encode(["error" => "Class name and education level are required"]);
    exit;
}

// Validate education_level is one of the ENUM options
$valid_levels = ['Primary', 'Middle', 'High'];
if (!in_array($education_level, $valid_levels)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid education level"]);
    exit;
}

try {
    // Insert class with education_level (ENUM string)
    $stmt = $conn->prepare("INSERT INTO classes (class_name, education_level) VALUES (?, ?)");
    $stmt->bind_param("ss", $class_name, $education_level);
    $stmt->execute();

    http_response_code(201);
    echo json_encode([
        "message" => "Class added successfully",
        "class_id" => $conn->insert_id
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "DB error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>
