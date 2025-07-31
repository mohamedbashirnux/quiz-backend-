<?php
// === HEADERS FOR JSON & CORS ===
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// === HANDLE OPTIONS (Preflight) ===
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// === DB CONNECTION ===
require_once '../connection/conn.php';

// === GET RAW JSON INPUT ===
$data = json_decode(file_get_contents('php://input'), true);

// === VALIDATE REQUIRED FIELDS ===
if (!isset($data['admin_id']) || !isset($data['username'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$admin_id = $data['admin_id'];
$username = $data['username'];
$password = isset($data['password']) && !empty($data['password']) 
            ? password_hash($data['password'], PASSWORD_DEFAULT) 
            : null;

// === PREPARE SQL DYNAMICALLY ===
if ($password) {
    $sql = "UPDATE admin SET username = ?, password = ? WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssi', $username, $password, $admin_id);
} else {
    $sql = "UPDATE admin SET username = ? WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $username, $admin_id);
}

// === EXECUTE & RESPOND ===
if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Admin updated successfully']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

// === CLEANUP ===
$stmt->close();
$conn->close();
?>
