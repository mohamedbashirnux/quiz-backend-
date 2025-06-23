<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Get the values from query string
$education_level_id = $_GET['education_level_id'] ?? null;
$class_id = $_GET['class_id'] ?? null;

// Validate inputs
if (!$education_level_id || !$class_id) {
    http_response_code(400);
    echo json_encode(["error" => "education_level_id and class_id are required"]);
    exit;
}

// Check if the class belongs to the selected education level
$check = $conn->prepare("SELECT id FROM classes WHERE id = ? AND education_level_id = ?");
$check->bind_param("ii", $class_id, $education_level_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid class for selected education level"]);
    exit;
}
$check->close();

// Fetch students in that class
$stmt = $conn->prepare("
    SELECT 
        s.student_id,
        s.full_name,
        s.gender,
        s.date_of_birth,
        s.parent_phone,
        s.created_at,
        c.class_name,
        e.level_name AS education_level
    FROM students s
    JOIN classes c ON s.class_id = c.id
    JOIN education_levels e ON c.education_level_id = e.id
    WHERE s.class_id = ?
");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = [
        "student_id" => $row["student_id"],
        "full_name" => $row["full_name"],
        "gender" => $row["gender"],
        "date_of_birth" => $row["date_of_birth"],
        "parent_phone" => $row["parent_phone"],
        "created_at" => $row["created_at"],
        "class_name" => $row["class_name"],
        "education_level" => $row["education_level"]
    ];
}

http_response_code(200);
echo json_encode(["students" => $students]);

$stmt->close();
$conn->close();
?>
