<?php
// === HEADERS FOR JSON + CORS ===
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// === HANDLE OPTIONS (CORS preflight) ===
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// === DB CONNECTION ===
require_once __DIR__ . '/../connection/conn.php';


try {
    // Prepare an array to hold counts
    $counts = [];

    // Define tables and keys
    $tables = [
        'admins' => 'admins',
        'teachers' => 'teachers',
        'students' => 'students',
        'classes' => 'classes',
        'quizzes' => 'quizzes'
    ];

    foreach ($tables as $key => $table) {
        // Use prepared statement for safety (even if no params here)
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM $table");
        if (!$stmt) {
            throw new Exception("Prepare failed for table $table: " . $conn->error);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $counts[$key] = (int) $row['count'];
        $stmt->close();
    }

    http_response_code(200);
    echo json_encode(['success' => true, 'data' => $counts]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

$conn->close();
