<?php
session_start();               // 🔹 Ensure session is started
header('Content-Type: application/json');
include '../include/db.php';

// -----------------------------
// Validate input
// -----------------------------
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid notification ID']);
    exit;
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

// -----------------------------
// Prepare and execute statement
// -----------------------------
$stmt = $conn->prepare("UPDATE `notifications` SET is_read = 1 WHERE id = ? AND user_id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare failed', 'mysql_error' => $conn->error]);
    exit;
}

$stmt->bind_param("ii", $id, $user_id);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'error' => 'Execution failed', 'mysql_error' => $stmt->error]);
    exit;
}

// -----------------------------
// Success
// -----------------------------
echo json_encode(['success' => true]);
?>
