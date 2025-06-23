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
$education_level_id = $data['education_level_id'] ?? '';

if (empty($class_name) || empty($education_level_id)) {
    http_response_code(400);
    echo json_encode(["error" => "Class name and level are required"]);
    exit;
}

try {
    // Insert class
    $stmt = $conn->prepare("INSERT INTO classes (class_name, education_level_id) VALUES (?, ?)");
    $stmt->bind_param("si", $class_name, $education_level_id);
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
