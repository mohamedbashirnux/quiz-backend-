<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../connection/conn.php';

$result = $conn->query("SELECT id, full_name FROM teachers");
$teachers = [];
while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}
echo json_encode(['teachers' => $teachers]);
$conn->close();
?>