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

// Query to fetch students
$sql = "SELECT student_id, full_name, department_name, class_name FROM Students";
$result = $conn->query($sql);

$students = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = [
            'student_id' => (int)$row['student_id'],
            'full_name' => $row['full_name'],
            'department_name' => $row['department_name'],
            'class_name' => $row['class_name']
        ];
    }
}

http_response_code(200);
echo json_encode(['students' => $students]);

$conn->close();
?>