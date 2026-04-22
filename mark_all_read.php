<?php
session_start();
header('Content-Type: application/json');
include '../include/db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not authenticated']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Prepare SQL to mark all notifications as read
$stmt = $conn->prepare("UPDATE `notifications` SET is_read = 1 WHERE user_id = ?");
if (!$stmt) {
    echo json_encode([
        'success' => false,
        'error' => 'Prepare failed',
        'mysql_error' => $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);

// Execute and check for errors
if (!$stmt->execute()) {
    echo json_encode([
        'success' => false,
        'error' => 'Execution failed',
        'mysql_error' => $stmt->error
    ]);
    exit;
}

// Success
echo json_encode(['success' => true]);
