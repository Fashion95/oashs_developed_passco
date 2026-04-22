<?php
// edit_file.php
header('Content-Type: application/json');
include 'db_connect.php'; // DB connection

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received.']);
    exit;
}

// Extract inputs
$id = isset($data['id']) ? intval($data['id']) : 0;
$file_name = isset($data['file_name']) ? trim($data['file_name']) : '';
$year = isset($data['year']) ? trim($data['year']) : '';
$subject = isset($data['subject']) ? trim($data['subject']) : '';

// Validate
if ($id <= 0 || empty($file_name) || empty($year) || empty($subject)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

try {
    // Check if file exists
    $stmtCheck = $conn->prepare("SELECT * FROM past_questions WHERE id = ?");
    $stmtCheck->execute([$id]);
    $file = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$file) {
        echo json_encode(['status' => 'error', 'message' => 'File not found.']);
        exit;
    }

    // Update record
    $stmt = $conn->prepare("UPDATE past_questions SET file_name = ?, year = ?, subject = ? WHERE id = ?");
    $stmt->execute([$file_name, $year, $subject, $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'success', 'message' => 'File details updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No changes were made.']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
