<?php
// === HEADERS FOR JSON & CORS ===
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// === HANDLE OPTIONS (CORS preflight) ===
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// === DB CONNECTION ===
require_once __DIR__ . '/../connection/conn.php';

// === HANDLE POST REQUEST ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $id = $data['id'] ?? null;
    $full_name = $data['full_name'] ?? null;
    $username = $data['username'] ?? null;
    $password = $data['password'] ?? null;  // raw password, hash if present
    $phone_number = $data['phone_number'] ?? null;

    if ($id && $full_name && $username) {
        // Hash password only if provided and not empty
        $update_password = !empty($password);
        if ($update_password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($update_password) {
            $sql = 'UPDATE teachers SET full_name = ?, username = ?, password = ?, phone_number = ? WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
                exit;
            }
            $stmt->bind_param('ssssi', $full_name, $username, $hashed_password, $phone_number, $id);
        } else {
            $sql = 'UPDATE teachers SET full_name = ?, username = ?, phone_number = ? WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
                exit;
            }
            $stmt->bind_param('sssi', $full_name, $username, $phone_number, $id);
        }

        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Teacher updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Execute failed: ' . $stmt->error]);
        }

        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
