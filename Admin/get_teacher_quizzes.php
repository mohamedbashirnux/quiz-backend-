<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once '../connection/conn.php';

$teacher_id = isset($_GET['teacher_id']) ? intval($_GET['teacher_id']) : 0;
if ($teacher_id <= 0) {
    echo json_encode(['quizzes' => []]);
    exit;
}

$sql = "SELECT q.id, q.title, q.class_id, q.subject_id, q.education_level_id, 
               c.class_name, s.subject_name, el.level_name
        FROM quizzes q
        JOIN classes c ON q.class_id = c.id
        JOIN subjects s ON q.subject_id = s.id
        JOIN education_levels el ON q.education_level_id = el.id
        WHERE q.teacher_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

$quizzes = [];
while ($row = $result->fetch_assoc()) {
    $quizzes[] = $row;
}

echo json_encode(['quizzes' => $quizzes]);
$stmt->close();
$conn->close();
?>