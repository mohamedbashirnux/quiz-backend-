<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$education_level_id = $_GET['education_level_id'] ?? null;

if ($education_level_id) {
    $stmt = $conn->prepare("SELECT id, class_name FROM classes WHERE education_level_id = ?");
    $stmt->bind_param("i", $education_level_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, class_name FROM classes");
}

$classes = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
}

http_response_code(200);
echo json_encode(["classes" => $classes]);

if (isset($stmt)) $stmt->close();
$conn->close();
?>
