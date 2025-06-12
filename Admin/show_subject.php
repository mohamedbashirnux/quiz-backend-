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

// Query to fetch subjects
$sql = "SELECT subject_id, subject_name, department_name, class_name FROM Subjects";
$result = $conn->query($sql);

$subjects = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = [
            'subject_id' => (int)$row['subject_id'],
            'subject_name' => $row['subject_name'],
            'department_name' => $row['department_name'],
            'class_name' => $row['class_name']
        ];
    }
}

http_response_code(200);
echo json_encode(['subjects' => $subjects]);

$conn->close();
?>