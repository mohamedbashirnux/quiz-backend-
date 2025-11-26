<?php
require_once '../connection/conn.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? null;

    if ($id) {
        $stmt = $conn->prepare('DELETE FROM teachers WHERE id=?');
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Teacher deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to delete teacher']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing teacher id']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
$conn->close(); 