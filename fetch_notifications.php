<?php
session_start();
header('Content-Type: application/json');
include '../include/db.php'; // make sure this path is correct

// -------------------------------
// Ensure user is logged in
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'unread' => 0,
        'notifications' => [],
        'error' => 'User not authenticated'
    ]);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// -------------------------------
// Prepare SQL safely
// -------------------------------
$sql = "
    SELECT 
        id,
        title,
        message,
        type,
        is_read,
        created_at
    FROM `notifications`   /* <-- Make sure your table name is exactly this! */
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
";

$stmt = $conn->prepare($sql);

// Hard debug if prepare fails
if (!$stmt) {
    echo json_encode([
        'unread' => 0,
        'notifications' => [],
        'error' => 'Prepare failed',
        'mysql_error' => $conn->error
    ]);
    exit;
}


$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    echo json_encode([
        'unread' => 0,
        'notifications' => [],
        'error' => 'Execution failed',
        'mysql_error' => $stmt->error
    ]);
    exit;
}

$result = $stmt->get_result();

$notifications = [];
$unreadCount = 0;

while ($row = $result->fetch_assoc()) {
    $is_read = (int)$row['is_read'];
    if ($is_read === 0) $unreadCount++;

    $notifications[] = [
        'id'      => (int)$row['id'],
        'title'   => $row['title'],
        'message' => $row['message'],
        'type'    => $row['type'] ?? '',
        'is_read' => $is_read === 1,
        'time'    => date('M d, H:i', strtotime($row['created_at']))
    ];
}

// -------------------------------
// Return JSON
// -------------------------------
echo json_encode([
    'unread' => $unreadCount,
    'notifications' => $notifications
]);
?>
