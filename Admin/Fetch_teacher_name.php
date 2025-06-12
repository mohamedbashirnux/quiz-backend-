<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Get teacher_id from query string
$teacher_id = $_GET['teacher_id'] ?? '';

if (empty($teacher_id) || !is_numeric($teacher_id)) {
    http_response_code(400);
    echo json_encode(["error" => "Valid teacher_id is required"]);
    exit;
}

try {
    // Prepare the query
    $stmt = $conn->prepare("SELECT full_name FROM teachers WHERE teacher_id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $teacher_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Teacher not found"]);
    } else {
        $row = $result->fetch_assoc();
        echo json_encode([
            "teacher_id" => (int)$teacher_id,
            "full_name" => $row['full_name']
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>
