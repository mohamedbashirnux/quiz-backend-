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

// Connect DB
require_once '../connection/conn.php';

// Get and validate input
$input = file_get_contents('php://input');
if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "No input data received"]);
    exit;
}

$data = json_decode($input, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON data: " . json_last_error_msg()]);
    exit;
}

$title = $data['title'] ?? '';
$time_duration = $data['time_duration'] ?? null;
$teacher_id = $data['teacher_id'] ?? null;
$subject_id = $data['subject_id'] ?? null;
$class_id = $data['class_id'] ?? null;
$education_level_id = $data['education_level_id'] ?? null;

// Validate required fields
if (empty($title) || !$teacher_id || !$subject_id || !$class_id || !$education_level_id || !$time_duration) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

try {
    // Insert quiz
    $stmt = $conn->prepare("INSERT INTO quizzes (title, time_duration, teacher_id, subject_id, class_id, education_level_id) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("siiiii", $title, $time_duration, $teacher_id, $subject_id, $class_id, $education_level_id);
    $stmt->execute();

    http_response_code(201);
    echo json_encode([
        "message" => "Quiz created successfully",
        "quiz_id" => $conn->insert_id
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>