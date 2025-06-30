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

// Optional filter by class_id
$class_id = $_GET['class_id'] ?? null;

if ($class_id) {
    // Get subjects with class information for one class only
    $stmt = $conn->prepare("
        SELECT s.id, s.subject_name, s.class_id, c.class_name, c.education_level 
        FROM subjects s
        JOIN classes c ON s.class_id = c.id
        WHERE s.class_id = ?
    ");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Get all subjects with class information
    $result = $conn->query("
        SELECT s.id, s.subject_name, s.class_id, c.class_name, c.education_level 
        FROM subjects s
        JOIN classes c ON s.class_id = c.id
    ");
}

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = [
        "id" => (int)$row["id"],
        "subject_name" => $row["subject_name"],
        "class_id" => (int)$row["class_id"],
        "class_name" => $row["class_name"],
        "education_level" => $row["education_level"]
    ];
}

http_response_code(200);
echo json_encode(["subjects" => $subjects]);

if (isset($stmt)) $stmt->close();
$conn->close();
?>