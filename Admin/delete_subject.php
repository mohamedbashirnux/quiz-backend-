<?php
require_once '../connection/conn.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? null;

    if ($id) {
        $stmt = $conn->prepare('DELETE FROM subjects WHERE id=?');
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Subject deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to delete subject']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing subject id']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
$conn->close(); 