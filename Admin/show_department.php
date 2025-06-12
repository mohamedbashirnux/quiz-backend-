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

// Query to fetch departments
$sql = "SELECT department_id, department_name FROM Departments";
$result = $conn->query($sql);

$departments = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = [
            'department_id' => (int)$row['department_id'],
            'department_name' => $row['department_name']
        ];
    }
}

http_response_code(200);
echo json_encode(['departments' => $departments]);

$conn->close();
?>