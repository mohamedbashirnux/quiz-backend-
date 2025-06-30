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

// We only need the teacher_id and subject_id for the allocation.
$teacher_id = $data['teacher_id'] ?? '';
$subject_id = $data['subject_id'] ?? '';

// Validate that we received the required IDs.
if (empty($teacher_id) || empty($subject_id)) {
    http_response_code(400); // Bad Request
    echo json_encode(["error" => "Teacher and Subject must be selected."]);
    exit;
}

try {
    // The UNIQUE KEY in your database already prevents duplicates,
    // so we can try to insert directly.
    $stmt = $conn->prepare("INSERT INTO allocate_teacher_subject (teacher_id, subject_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $teacher_id, $subject_id);

    if ($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode(["message" => "Teacher allocated to subject successfully!"]);
    } else {
        // If the database returns a "duplicate entry" error (code 1062),
        // we can send back a user-friendly message.
        if ($conn->errno === 1062) {
            http_response_code(409); // Conflict
            echo json_encode(["error" => "This teacher has already been allocated to this subject."]);
        } else {
            // For any other database error.
            throw new Exception($stmt->error);
        }
    }

} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["error" => "A database error occurred: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>