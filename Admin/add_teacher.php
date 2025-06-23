<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

$full_name = $data['full_name'] ?? '';
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$phone_number = $data['phone_number'] ?? '';

// Validation
if (empty($full_name) || empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Full name, username, and password are required"]);
    exit;
}

// Check for duplicate username
$stmt = $conn->prepare("SELECT id FROM teachers WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["error" => "Username already exists"]);
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert
$stmt = $conn->prepare("INSERT INTO teachers (full_name, username, password, phone_number) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $full_name, $username, $hashed_password, $phone_number);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Teacher added successfully", "teacher_id" => $conn->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "DB Error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
