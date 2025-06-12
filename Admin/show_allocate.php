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

try {
    // Fetch all teacher assignments
    $sql = "SELECT id, teacher_id, full_name, department_name, class_name, subject_id, assigned_at FROM assign_teacher ORDER BY assigned_at DESC";
    $result = $conn->query($sql);

    $assignments = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $assignments[] = [
                'id' => (int)$row['id'],
                'teacher_id' => (int)$row['teacher_id'],
                'full_name' => $row['full_name'],
                'department_name' => $row['department_name'],
                'class_name' => $row['class_name'],
                'subject_id' => (int)$row['subject_id'],
                'assigned_at' => $row['assigned_at']
            ];
        }
    }

    http_response_code(200);
    echo json_encode(['assignments' => $assignments]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    $conn->close();
}
?>
