<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Username and password are required"]);
    exit;
}

// JOIN with classes to get class_name
$stmt = $conn->prepare(
    "SELECT s.id, s.student_id, s.username, s.password, s.full_name, s.gender, s.date_of_birth, s.parent_phone, s.class_id, s.created_at, c.class_name
     FROM students s
     LEFT JOIN classes c ON s.class_id = c.id
     WHERE s.username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid username or password"]);
    exit;
}

$student = $result->fetch_assoc();

if (password_verify($password, $student['password'])) {
    http_response_code(200);
    echo json_encode([
        "message" => "Login successful",
        "id" => (int)$student['id'],
        "student_id" => (int)$student['student_id'],
        "username" => $student['username'],
        "full_name" => $student['full_name'],
        "gender" => $student['gender'],
        "date_of_birth" => $student['date_of_birth'],
        "parent_phone" => $student['parent_phone'],
        "class_id" => $student['class_id'],
        "class_name" => $student['class_name'], // <-- now included!
        "created_at" => $student['created_at']
    ]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Invalid username or password"]);
}

$stmt->close();
$conn->close();
?>