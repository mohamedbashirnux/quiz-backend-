<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once '../connection/conn.php';

$data = json_decode(file_get_contents('php://input'), true);

$student_id = $data['student_id'] ?? null;
$answers = $data['answers'] ?? [];

if (!$student_id || !is_array($answers) || empty($answers)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing student_id or answers"]);
    exit;
}

// Get the quiz_id from the first answer (all answers are for the same quiz)
$quiz_id = $answers[0]['quiz_id'] ?? null;

// Check if this student already submitted for this quiz
$check_stmt = $conn->prepare("SELECT COUNT(*) FROM student_answers WHERE student_id = ? AND quiz_id = ?");
$check_stmt->bind_param("si", $student_id, $quiz_id); // <-- FIX: s for student_id (string), i for quiz_id (int)
$check_stmt->execute();
$check_stmt->bind_result($already_submitted);
$check_stmt->fetch();
$check_stmt->close();

if ($already_submitted > 0) {
    http_response_code(409);
    echo json_encode(["error" => "You have already submitted this quiz."]);
    exit;
}

foreach ($answers as $ans) {
    $quiz_id = $ans['quiz_id'];
    $question_id = $ans['question_id'];
    $answer = $ans['answer'];

    // Get question type and marks
    $qstmt = $conn->prepare("SELECT question_type, marks FROM questions WHERE id = ?");
    $qstmt->bind_param("i", $question_id);
    $qstmt->execute();
    $qstmt->bind_result($question_type, $marks);
    $qstmt->fetch();
    $qstmt->close();

    $is_correct = 0;

    if ($question_type == 'short_answer') {
        $selected_answer = strval($answer); // Ensure string
        $stmt = $conn->prepare("INSERT INTO student_answers (student_id, quiz_id, question_id, selected_answer, is_correct) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(["error" => "Prepare failed: " . $conn->error]);
            exit;
        }
        $stmt->bind_param("ssiss", $student_id, $quiz_id, $question_id, $selected_answer, $is_correct); // <-- FIX: ssiss
        $stmt->execute();
        $stmt->close();
        continue;
    } else {
        $selected_answer = strval($answer); // Always use string for TEXT column!
        $ostmt = $conn->prepare("SELECT is_correct FROM options WHERE id = ?");
        $ostmt->bind_param("i", $answer); // $answer is still int here
        $ostmt->execute();
        $ostmt->bind_result($is_correct_option);
        $ostmt->fetch();
        $ostmt->close();
        if ($is_correct_option == 1) {
            $is_correct = 1;
        }
        $stmt = $conn->prepare("INSERT INTO student_answers (student_id, quiz_id, question_id, selected_answer, is_correct) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(["error" => "Prepare failed: " . $conn->error]);
            exit;
        }
        $stmt->bind_param("ssiss", $student_id, $quiz_id, $question_id, $selected_answer, $is_correct); // <-- FIX: ssiss
        $stmt->execute();
        $stmt->close();
    }
}

http_response_code(201);
echo json_encode([
    "message" => "Answers submitted successfully!"
]);
$conn->close();
?>