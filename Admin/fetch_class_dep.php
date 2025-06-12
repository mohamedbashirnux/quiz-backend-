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

// Get the action from query parameter
$action = $_GET['action'] ?? '';

try {
    if ($action === 'departments') {
        // Fetch all departments
        $sql = "SELECT department_id, department_name FROM Departments";
        $result = $conn->query($sql);

        $departments = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $departments[] = [
                    'department_id' => (int)$row['department_id'],
                    'department_name' => $row['department_name']
                ];
            }
        }

        http_response_code(200);
        echo json_encode(['departments' => $departments]);

    } elseif ($action === 'classes') {
        // Get department name from query parameter
        $department_name = $_GET['department_name'] ?? '';

        if (empty($department_name)) {
            http_response_code(400);
            echo json_encode(["error" => "Department name is required"]);
            exit;
        }

        // Fetch classes for the selected department
        $stmt = $conn->prepare("SELECT class_id, class_name FROM Classes WHERE department_name = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("s", $department_name);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $result = $stmt->get_result();
        $classes = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $classes[] = [
                    'class_id' => (int)$row['class_id'],
                    'class_name' => $row['class_name']
                ];
            }
        }

        http_response_code(200);
        echo json_encode(['classes' => $classes]);

    } else {
        http_response_code(400);
        echo json_encode(["error" => "Invalid action. Use 'departments' or 'classes'"]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>