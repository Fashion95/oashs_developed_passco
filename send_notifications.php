<?php
header('Content-Type: application/json');
include '../include/db.php';

$title   = trim($_POST['title'] ?? '');
$message = trim($_POST['message'] ?? '');
$type    = $_POST['type'] ?? '';
$link    = trim($_POST['link'] ?? '');
$user_id = (int)($_POST['user_id'] ?? 0);

if ($title === '' || $message === '' || $type === '') {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

/* ================= SYSTEM → ALL USERS ================= */
if ($type === 'system') {

    $users = $conn->query("SELECT user_id FROM user_signup");
    if (!$users) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    if ($users->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No users found']);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO notifications (user_id, title, message, type, link, is_read)
         VALUES (?, ?, ?, ?, ?, 0)"
    );
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    while ($u = $users->fetch_assoc()) {
        if (!$stmt->bind_param("issss", $u['user_id'], $title, $message, $type, $link)) {
            echo json_encode(['success' => false, 'message' => 'Bind failed: ' . $stmt->error]);
            exit;
        }
        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'message' => 'Execute failed: ' . $stmt->error]);
            exit;
        }
    }

    $stmt->close();
    echo json_encode(['success' => true, 'message' => 'Notification sent to all users']);
    exit;
}

/* ================= INDIVIDUAL ================= */
if ($type === 'message') {

    if ($user_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Please select a user']);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO notifications (user_id, title, message, type, link, is_read)
         VALUES (?, ?, ?, ?, ?, 0)"
    );
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }

    if (!$stmt->bind_param("issss", $user_id, $title, $message, $type, $link)) {
        echo json_encode(['success' => false, 'message' => 'Bind failed: ' . $stmt->error]);
        exit;
    }

    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'message' => 'Execute failed: ' . $stmt->error]);
        exit;
    }

    $stmt->close();
    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    exit;
}

// Invalid type
echo json_encode(['success' => false, 'message' => 'Invalid notification type']);
exit;
?>
