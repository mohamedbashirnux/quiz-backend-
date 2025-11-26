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

// Check if an education_level filter is provided in the URL query
$education_level = $_GET['education_level'] ?? null;

$sql = "SELECT id, class_name, education_level FROM classes";
$params = [];
$types = "";

if ($education_level) {
    // Append a WHERE clause if the filter is present
    $sql .= " WHERE education_level = ?";
    $params[] = $education_level;
    $types .= "s";
}

try {
    if ($education_level) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // If no filter, run a simple query
        $result = $conn->query($sql);
    }
    
    $classes = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $classes[] = $row;
        }
    }
    
    http_response_code(200);
    echo json_encode(["classes" => $classes]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>  