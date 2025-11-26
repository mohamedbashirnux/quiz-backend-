<?php
header('Content-Type: application/json');
include '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Missing admin_id']);
    exit;
}
$admin_id = $data['admin_id'];

$sql = "DELETE FROM admin WHERE admin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $admin_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
$stmt->close();
$conn->close(); 