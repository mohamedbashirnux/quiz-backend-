<?php
// Enable CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Input data from Flutter app
$class_id = $data['class_id'] ?? '';
$student_id = $data['student_id'] ?? '';
$full_name = $data['full_name'] ?? '';
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';
$gender = $data['gender'] ?? '';
$dob = $data['date_of_birth'] ?? null;
$parent_phone = $data['parent_phone'] ?? '';

// Validate required fields
if (empty($class_id) || empty($student_id) || empty($full_name) || empty($username) || empty($password) || empty($gender)) {
    http_response_code(400);
    echo json_encode(["error" => "Required fields are missing. Please fill out all parts of the form."]);
    exit;
}

try {
    // Check for duplicate student_id
    $stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        http_response_code(409); // 409 Conflict is more appropriate here
        echo json_encode(["error" => "A student with this ID already exists."]);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Check for duplicate username
    $stmt = $conn->prepare("SELECT id FROM students WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["error" => "This username is already taken. Please choose another."]);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare statement to insert the new student
    $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, username, password, gender, date_of_birth, parent_phone, class_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $student_id, $full_name, $username, $hashed_password, $gender, $dob, $parent_phone, $class_id);

    // Execute and check for success
    if ($stmt->execute()) {
        http_response_code(201); // 201 Created
        echo json_encode([
            "message" => "Student registered successfully!",
            "student_db_id" => $conn->insert_id
        ]);
    } else {
        throw new Exception($stmt->error);
    }

} catch (Exception $e) {
    http_response_code(500); // 500 Internal Server Error
    echo json_encode(["error" => "Database error: " . $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>