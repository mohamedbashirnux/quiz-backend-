<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$sql = "SELECT id, level_name FROM education_levels ORDER BY id ASC";
$result = $conn->query($sql);

$levels = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $levels[] = [
            'id' => (int)$row['id'],
            'level_name' => $row['level_name']
        ];
    }
}

http_response_code(200);
echo json_encode(["levels" => $levels]);

$conn->close();
?>
