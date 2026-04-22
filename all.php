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

<?php
include '../include/header.php';
//  session_start();

?>
<body>
    <!-- <div class="dashboard"> -->
<?php 
include '../include/sidebar.php';
?>


<!-- Main Content -->
<div class="main-content" id="main-content">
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
</div>


<footer>
    <p>&copy; 2025 Edu Dashboard. All rights reserved.</p>
    <p><a href="mailto:oashsdeveloped@gmail.com" style="color: yellow; text-decoration: none;">Feedback & Contact Us</a></p>
</footer>
<script src="../assets/js/theme.js"></script>

<script src="../notification/notifications.js"></script>

<script>
    
    function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");

    // Toggle collapsed class
    sidebar.classList.toggle("collapsed");

    // Adjust main content margin
    mainContent.style.marginLeft = sidebar.classList.contains("collapsed") ? "60px" : "250px";

    // Save state to localStorage
    localStorage.setItem("sidebarCollapsed", sidebar.classList.contains("collapsed"));
}

// On page load, check saved state
document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");
    const isCollapsed = localStorage.getItem("sidebarCollapsed") === "true";

    if (isCollapsed) {
        sidebar.classList.add("collapsed");
        mainContent.style.marginLeft = "60px";
    } else {
        sidebar.classList.remove("collapsed");
        mainContent.style.marginLeft = "250px";
    }
});



    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");
    }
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
