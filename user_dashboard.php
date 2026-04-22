<?php
session_start();
include_once '../include/auth_check.php';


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
  <div class="header-container">

    <!-- Left Side: Welcome Header -->
    <div class="header-left">
        <h2>
            Welcome,
            <span class="user-name">
                <?php 
                    if (isset($_SESSION['first_name'])) {
                        echo htmlspecialchars($_SESSION['first_name'] . ' ' . ($_SESSION['last_name'] ?? ''));
                    } else {
                        echo "Student";
                    }
                ?>
            </span> 👋
        </h2>
    </div>

    <!-- Right Side: Top Actions -->
    <div class="header-right">

        <!-- Notification -->
        <div class="notification-wrapper">
            <button id="notificationBtn" class="notification-btn" aria-label="Notifications">
                <i class="fas fa-bell"></i>
                <span id="notificationCount" class="notification-count">0</span>
            </button>

            <div id="notificationDropdown" class="notification-dropdown">
                <div class="notification-header">
                    <span>Notifications</span>
                    <button id="markAllRead">Mark all as read</button>
                </div>

                <ul id="notificationList">
                    <!-- Notifications injected dynamically -->
                </ul>

                <div class="notification-footer">
                    <a href="../notification/all_notification.php">See all</a>
                </div>
            </div>
        </div>

        <!-- Dark Mode Toggle -->
        <button id="themeToggle" class="theme-toggle" title="Dark Mode">
            <i class="fas fa-moon"></i>
        </button>

        <!-- Logout -->
        <a href="../login/logout.php" class="logout-icon" title="Log Out">
            <i class="fas fa-sign-out-alt"></i>
        </a>

    </div>
</div>
    <!-- Dashboard Widgets -->
    <div class="widgets">
        <div class="widget">
            <h3>AI Study Plan</h3>
            <p>Personalized study recommendations.</p>
        </div>
        <div class="widget">
            <h3>Live Q&A</h3>
            <p>Join expert sessions & ask questions.</p>
        </div>
        <div class="widget">
            <h3>Performance Analytics</h3>
            <p>Track progress with real-time stats.</p>
        </div>
        <div class="widget">
            <h3>Educational News</h3>
            <p>Stay updated on the recent information on education</p>
        </div>
    </div>
</div>
<!-- Custom Confirmation Modal -->
<div id="confirmModal" class="modal">
    <div class="modal-content">
        <p id="confirmMessage">Are you sure?</p>
        <div class="modal-buttons">
            <button id="confirmOk">OK</button>
            <button id="confirmCancel">Cancel</button>
        </div>
    </div>
</div>

<!-- Notification sound -->
<audio id="notificationSound" src="../assets/sounds/notification.mp3" preload="auto"></audio>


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

const subjectsSection = document.querySelector('.subjects');

function updateSubjectsGrid() {
    const sidebar = document.getElementById("sidebar");
    if (!subjectsSection || !sidebar) return;

    if (sidebar.classList.contains("collapsed")) {
        subjectsSection.classList.add("grid-collapsed");
        subjectsSection.classList.remove("grid-default");
    } else {
        subjectsSection.classList.add("grid-default");
        subjectsSection.classList.remove("grid-collapsed");
    }
}

// Update grid when toggle is clicked
document.querySelector(".toggle-btn").addEventListener("click", () => {
    setTimeout(updateSubjectsGrid, 310); // Slight delay for smooth transition
});

// Update grid on page load (remember collapsed state from localStorage)
document.addEventListener("DOMContentLoaded", () => {
    updateSubjectsGrid();
});

    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");
    }
    
</script>
</body>
</html>
