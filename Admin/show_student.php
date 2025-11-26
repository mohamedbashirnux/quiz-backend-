<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Optional filter by class_id, sent from the Flutter app
$class_id = $_GET['class_id'] ?? null;

// The base query joins students with classes and education levels
// to get all the necessary information in one go.
$query = "
    SELECT 
        s.id,
        s.student_id,
        s.full_name,
        s.username,
        s.gender,
        s.date_of_birth,
        s.parent_phone,
        s.class_id,
        c.class_name,
        c.education_level
    FROM students s
    JOIN classes c ON s.class_id = c.id
";

if ($class_id) {
    // If a class_id is provided, add a WHERE clause to filter
    $query .= " WHERE s.class_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // If no class_id, execute the query to get all students
    $result = $conn->query($query);
}

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

http_response_code(200);
echo json_encode(["students" => $students]);

if (isset($stmt)) $stmt->close();
$conn->close();
?>