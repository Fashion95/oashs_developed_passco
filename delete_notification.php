<?php
session_start();
header('Content-Type: application/json');
include '../include/db.php';

// Check user session
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit;
}

// Validate notification ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid notification ID']);
    exit;
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

// Prepare DELETE statement
$stmt = $conn->prepare("DELETE FROM `notifications` WHERE id = ? AND user_id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare failed', 'mysql_error' => $conn->error]);
    exit;
}

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

// Check if any row was actually deleted
if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Notification deleted successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Notification not found or already deleted']);
}

$stmt->close();
$conn->close();
?>
