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

// Get input data
$input = file_get_contents('php://input');
if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "No input data received"]);
    exit;
}

$data = json_decode($input, true);
$level_name = $data['level_name'] ?? '';

if (empty($level_name)) {
    http_response_code(400);
    echo json_encode(["error" => "Education level name is required"]);
    exit;
}

try {
    // Check if already exists
    $stmt = $conn->prepare("SELECT id FROM education_levels WHERE level_name = ?");
    $stmt->bind_param("s", $level_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(["error" => "This level already exists"]);
        exit;
    }

    $stmt->close();

    // Insert new level
    $stmt = $conn->prepare("INSERT INTO education_levels (level_name) VALUES (?)");
    $stmt->bind_param("s", $level_name);
    $stmt->execute();

    http_response_code(201);
    echo json_encode([
        "message" => "Education level added successfully",
        "level_id" => $conn->insert_id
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
