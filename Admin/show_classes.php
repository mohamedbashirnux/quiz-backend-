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

// Query to fetch classes
$sql = "SELECT class_id, class_name, department_name FROM Classes";
$result = $conn->query($sql);

$classes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $classes[] = [
            'class_id' => (int)$row['class_id'],
            'class_name' => $row['class_name'],
            'department_name' => $row['department_name']
        ];
    }
}

http_response_code(200);
echo json_encode(['classes' => $classes]);

$conn->close();
?>