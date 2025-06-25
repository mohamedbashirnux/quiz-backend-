<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// 🔒 Validate input
if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Username and password are required"]);
    exit;
}

// 🧠 Match teacher by username
$stmt = $conn->prepare("SELECT id, full_name, username, password FROM teachers WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid username or password"]);
    exit;
}

$teacher = $result->fetch_assoc();

// ✅ Password check
if (password_verify($password, $teacher['password'])) {
    http_response_code(200);
    echo json_encode([
        "message" => "Login successful",
        "teacher_id" => (int)$teacher['id'],
        "full_name" => $teacher['full_name'],
        "username" => $teacher['username']
    ]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Invalid username or password"]);
}

$stmt->close();
$conn->close();
?>
