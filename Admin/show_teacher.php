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

$result = $conn->query("SELECT id, full_name, username, phone_number, created_at FROM teachers ORDER BY id DESC");

$teachers = [];
while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}

http_response_code(200);
echo json_encode(["teachers" => $teachers]);

$conn->close();
?>
