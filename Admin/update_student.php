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

// === CONNECT TO DB ===
require_once __DIR__ . '/../connection/conn.php';

// === HANDLE POST REQUEST ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // Extract fields safely
    $id = $data['id'] ?? null;
    $student_id = $data['student_id'] ?? null;
    $full_name = $data['full_name'] ?? null;
    $username = $data['username'] ?? null;
    $password = $data['password'] ?? null; // raw password, gotta hash if provided
    $gender = $data['gender'] ?? null;
    $date_of_birth = $data['date_of_birth'] ?? null;
    $parent_phone = $data['parent_phone'] ?? null;
    $class_id = $data['class_id'] ?? null;

    // Check required fields except password (password might be optional if not changing)
    if ($id && $student_id && $full_name && $username && $gender && $date_of_birth && $parent_phone && $class_id) {

        // Hash password only if provided and not empty
        $hashed_password = null;
        $update_password = false;
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_password = true;
        }

        // Prepare SQL dynamically based on password presence
        if ($update_password) {
            $sql = 'UPDATE students SET student_id=?, full_name=?, username=?, password=?, gender=?, date_of_birth=?, parent_phone=?, class_id=? WHERE id=?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
                exit;
            }
            $stmt->bind_param('sssssssii', $student_id, $full_name, $username, $hashed_password, $gender, $date_of_birth, $parent_phone, $class_id, $id);
        } else {
            $sql = 'UPDATE students SET student_id=?, full_name=?, username=?, gender=?, date_of_birth=?, parent_phone=?, class_id=? WHERE id=?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
                exit;
            }
            $stmt->bind_param('ssssssii', $student_id, $full_name, $username, $gender, $date_of_birth, $parent_phone, $class_id, $id);
        }

        // Execute & respond
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Student updated successfully']);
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
