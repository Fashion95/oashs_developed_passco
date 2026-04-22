<?php
session_start(); // ✅ Must be first
include '../include/db.php';

// Redirect to login if user not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Fetch all notifications for the user
$stmt = $conn->prepare("SELECT id, title, message, type, is_read, created_at FROM `notifications` WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$notifications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Notifications</title>
    <link rel="stylesheet" href="../assets/css/fontawesome6.css">
    <style>
        body { font-family: Arial, sans-serif; margin:0; background:#f4f4f4; }
        .main-content { margin-left: 250px; padding: 20px; }
        ul { list-style: none; padding: 0; }
        li { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; border-radius:5px; margin-bottom:5px; }
        li.unread { background-color: #e6f7ff; font-weight: bold; }
        .notif-message { flex-grow:1; }
        .notif-time { font-size:12px; color:#999; margin-left:10px; }
        .btn { cursor:pointer; padding:5px 10px; border:none; border-radius:5px; }
        .btn-read { background:#007bff; color:#fff; margin-right:5px; }
        .btn-delete { background:#dc3545; color:#fff; }
        .toast { position: fixed; top: 20px; right: 20px; background:#333; color:#fff; padding:10px 20px; border-radius:5px; opacity:0.9; z-index:9999; }
        .toast.success { background: #28a745; }
        .toast.error { background: #dc3545; }
        .toast.fade { opacity:0; transition: opacity 0.5s ease; }
        .back-btn { display:inline-block; padding:8px 15px; background:#2E7D32; color:white; border-radius:5px; text-decoration:none; margin-bottom:15px; }
    </style>
</head>
<body>

<div class="main-content">
    <div class="container">
       

        <h2>All Notifications</h2>
        <ul id="notificationList">
            <?php if (empty($notifications)): ?>
                <li>No notifications found.</li>
            <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                    <li class="<?= $n['is_read'] ? '' : 'unread' ?>" data-id="<?= $n['id'] ?>">
                        <div class="notif-message">
                            <?= htmlspecialchars($n['message']) ?>
                            <span class="notif-time"><?= date('M d, H:i', strtotime($n['created_at'])) ?></span>
                        </div>
                        <div>
                            <?php if (!$n['is_read']): ?>
                                <button class="btn btn-read">Mark as read</button>
                            <?php endif; ?>
                            <button class="btn btn-delete">Delete</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
         <!-- Back to Dashboard -->
        <a href="../Users/user_dashboard.php" class="back-btn">&larr; Back to Dashboard</a>
    </div>
</div>



<script>
// Toast helper
function showToast(message, type='success') {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.className = `toast ${type}`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.classList.add('fade'); setTimeout(() => toast.remove(), 500); }, 3000);
}

// Mark notification as read
document.querySelectorAll('.btn-read').forEach(btn => {
    btn.addEventListener('click', () => {
        const li = btn.closest('li');
        const id = li.dataset.id;
        fetch(`../notification/mark_read.php?id=${id}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    li.classList.remove('unread');
                    btn.remove();
                    showToast('Notification marked as read', 'success');
                } else {
                    showToast(data.error || 'Failed to mark as read', 'error');
                }
            }).catch(() => showToast('Something went wrong', 'error'));
    });
});

// Delete notification
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', () => {
        const li = btn.closest('li');
        const id = li.dataset.id;
        if (confirm('Are you sure you want to delete this notification?')) {
            fetch(`../notification/delete_notification.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        li.remove();
                        showToast(data.message || 'Deleted successfully', 'success');
                    } else {
                        showToast(data.error || 'Failed to delete', 'error');
                    }
                }).catch(() => showToast('Something went wrong', 'error'));
        }
    });
});
</script>
</body>
</html>
