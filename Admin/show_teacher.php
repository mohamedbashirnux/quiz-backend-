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

// Query to fetch teachers (excluding password)
$sql = "SELECT teacher_id, full_name FROM Teachers";
$result = $conn->query($sql);

$teachers = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $teachers[] = [
            'teacher_id' => (int)$row['teacher_id'],
            'full_name' => $row['full_name']
        ];
    }
}

http_response_code(200);
echo json_encode(['teachers' => $teachers]);

$conn->close();
?>