<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

$quiz_id = isset($data['quiz_id']) ? (int)$data['quiz_id'] : 0;
$question_text = $data['question_text'] ?? '';
$question_type = $data['question_type'] ?? '';
$marks = isset($data['marks']) ? (int)$data['marks'] : 1;
$options = $data['options'] ?? []; // Array of options

if (empty($quiz_id) || empty($question_text) || empty($question_type)) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert question
    $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, question_type, marks) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $quiz_id, $question_text, $question_type, $marks);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to insert question: " . $stmt->error);
    }
    
    $question_id = $conn->insert_id;
    $stmt->close();
    
    // Insert options if provided
    if (!empty($options) && ($question_type === 'multiple_choice' || $question_type === 'true_false')) {
        $option_stmt = $conn->prepare("INSERT INTO options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
        
        foreach ($options as $option) {
            $option_text = $option['text'] ?? '';
            $is_correct = isset($option['is_correct']) ? (bool)$option['is_correct'] : false;
            
            $option_stmt->bind_param("isi", $question_id, $option_text, $is_correct);
            if (!$option_stmt->execute()) {
                throw new Exception("Failed to insert option: " . $option_stmt->error);
            }
        }
        $option_stmt->close();
    }
    
    // Commit transaction
    $conn->commit();
    
    http_response_code(201);
    echo json_encode(["message" => "Question and options added successfully"]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    http_response_code(500);
    echo json_encode(["error" => "Failed to add question", "details" => $e->getMessage()]);
}

$conn->close();
?>