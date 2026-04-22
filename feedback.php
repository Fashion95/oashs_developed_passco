<?php
session_start();
include_once '../include/auth_check.php';
include '../include/header.php';
?>

<body>

<?php include '../include/sidebar.php'; ?>

<div class="main-content" id="main-content">

    <div class="feedback-container">
        <h2>Send Feedback</h2>

        <form method="POST" action="submit_feedback.php">

            <!-- Display-only name -->
            <input
                type="text"
                value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>"
                readonly
                class="readonly-input"
            >

            <!-- Actual submitted values -->
            <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
            <input type="hidden" name="name" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>">

            <input
                type="email"
                name="email"
                placeholder="Your Email"
                required
            >

            <textarea
                name="message"
                placeholder="Your Feedback"
                rows="5"
                required
            ></textarea>

            <button type="submit" name="send_feedback">
                Send Feedback
            </button>

        </form>
    </div>

</div>

<footer class="dashboard-footer">
    <p>&copy; 2025 Edu Dashboard. All rights reserved.</p>
    <p>
        <a href="mailto:oashsdeveloped@gmail.com">Feedback & Contact Us</a>
    </p>
</footer>

<script src="../assets/js/theme.js"></script>
<script src="../assets/js/sweetalert2.all.min.js"></script>
<?php if (isset($_SESSION['toast'])): ?>
<script>
/* ===== Sidebar collapse persistence ===== */
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");

    sidebar.classList.toggle("collapsed");
    mainContent.style.marginLeft = sidebar.classList.contains("collapsed") ? "60px" : "250px";

    localStorage.setItem("sidebarCollapsed", sidebar.classList.contains("collapsed"));
}

document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");

    if (localStorage.getItem("sidebarCollapsed") === "true") {
        sidebar.classList.add("collapsed");
        mainContent.style.marginLeft = "60px";
    }
});
document.addEventListener("DOMContentLoaded", () => {

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        iconColor: '#fff',
        customClass: {
            popup: 'modern-toast'
        },
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        showClass: {
            popup: 'swal2-show'
        },
        hideClass: {
            popup: 'swal2-hide'
        }
    });

    Toast.fire({
        icon: '<?= $_SESSION['toast']['type']; ?>',
        title: '<?= $_SESSION['toast']['message']; ?>'
    });

});
</script>
<?php unset($_SESSION['toast']); endif; ?>
</body>
</html>
