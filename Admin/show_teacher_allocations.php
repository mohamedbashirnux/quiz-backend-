<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$teacher_id = $_GET['teacher_id'] ?? null;

if (!$teacher_id) {
    http_response_code(400);
    echo json_encode(["error" => "teacher_id is required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        ats.id,
        s.subject_name,
        c.class_name,
        e.level_name
    FROM allocate_teacher_subject ats
    JOIN subjects s ON ats.subject_id = s.id
    JOIN classes c ON ats.class_id = c.id
    JOIN education_levels e ON ats.education_level_id = e.id
    WHERE ats.teacher_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "subject_name" => $row["subject_name"],
        "class_name" => $row["class_name"],
        "education_level" => $row["level_name"]
    ];
}

http_response_code(200);
echo json_encode(["allocations" => $data]);

$stmt->close();
$conn->close();
?>
