<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

// Check if a class_id is provided in the URL
if (!isset($_GET['class_id']) || empty($_GET['class_id'])) {
    // If no class_id is sent, return an empty list.
    // The app requires a class to be selected to show allocations.
    echo json_encode(['allocations' => []]);
    exit;
}

$class_id = $_GET['class_id'];

// This is the corrected query.
// It uses a WHERE clause to filter allocations based on the class_id 
// that the subject belongs to.
$stmt = $conn->prepare("
    SELECT 
        t.full_name AS teacher_name,
        s.subject_name
    FROM 
        allocate_teacher_subject ats
    JOIN 
        teachers t ON ats.teacher_id = t.id
    JOIN 
        subjects s ON ats.subject_id = s.id
    WHERE 
        s.class_id = ?
");
$stmt->bind_param("i", $class_id);
$stmt->execute();
$result = $stmt->get_result();

$allocations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $allocations[] = $row;
    }
}

http_response_code(200);
echo json_encode(["allocations" => $allocations]);

$stmt->close();
$conn->close();
?>