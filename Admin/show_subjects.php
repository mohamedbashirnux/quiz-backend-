<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Optional filter by class_id
$class_id = $_GET['class_id'] ?? null;

if ($class_id) {
    // Get subjects for one class only
    $stmt = $conn->prepare("SELECT subject_name, class_id FROM subjects WHERE class_id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Get all subjects
    $result = $conn->query("SELECT subject_name, class_id FROM subjects");
}

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = [
        "subject_name" => $row["subject_name"],
        "class_id" => (int)$row["class_id"]
    ];
}

http_response_code(200);
echo json_encode(["subjects" => $subjects]);

if (isset($stmt)) $stmt->close();
$conn->close();
?>
