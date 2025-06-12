    <?php
    // Error reporting
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Headers
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    // Preflight OPTIONS request
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    require_once '../connection/conn.php';

    // Get action
    $action = $_GET['action'] ?? '';

    try {
        if ($action === 'departments') {
            // ✅ Get unique department names from subjects
            $sql = "SELECT DISTINCT department_name FROM subjects ORDER BY department_name";
            $result = $conn->query($sql);

            if (!$result) {
                throw new Exception("Query failed: " . $conn->error);
            }

            $departments = [];
            while ($row = $result->fetch_assoc()) {
                $departments[] = $row['department_name'];
            }

            echo json_encode([
                'status' => 'success',
                'departments' => $departments
            ]);

        } elseif ($action === 'classes') {
            $department_name = $_GET['department_name'] ?? '';
            if (empty($department_name)) throw new Exception("Department name is required");

            // ✅ Get unique class names for selected department
            $sql = "SELECT DISTINCT class_name 
                    FROM subjects 
                    WHERE department_name = ? 
                    ORDER BY class_name";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $department_name);
            $stmt->execute();
            $result = $stmt->get_result();

            $classes = [];
            while ($row = $result->fetch_assoc()) {
                $classes[] = $row['class_name'];
            }

            echo json_encode([
                'status' => 'success',
                'classes' => $classes
            ]);

        } elseif ($action === 'subjects') {
            $department_name = $_GET['department_name'] ?? '';
            $class_name = $_GET['class_name'] ?? '';
            if (empty($department_name) || empty($class_name)) {
                throw new Exception("Department and class names are required");
            }

            // ✅ Get subject names by department + class
            $sql = "SELECT subject_id, subject_name 
                    FROM subjects 
                    WHERE department_name = ? AND class_name = ? 
                    ORDER BY subject_name";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $department_name, $class_name);
            $stmt->execute();
            $result = $stmt->get_result();

            $subjects = [];
            while ($row = $result->fetch_assoc()) {
                $subjects[] = $row;
            }

            echo json_encode([
                'status' => 'success',
                'subjects' => $subjects
            ]);

        } else {
            // 🚨 Invalid action
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => "Invalid action. Use 'departments', 'classes', or 'subjects'."
            ]);
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) $stmt->close();
        if (isset($conn)) $conn->close();
    }
    ?>
