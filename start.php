
<!DOCTYPE html>
<html lang="en">
<?php
include'../include/header.php';

?>
<body>
   <?php 
include'../include/sidebar.php';

?>
    <!-- Main Content -->
    <div class="main-content" id="main-content">
       <section class="subjects">
            <a href="core.php" class="card">
                <i class="fas fa-calculator"></i>
                <span>Core Maths</span>
            </a>
            <a href="science.php" class="card">
                <i class="fas fa-flask"></i>
                <span>Science</span>
            </a>
            <a href="english.php" class="card">
                <i class="fas fa-scroll"></i>
                <span>English</span>
            </a>
            <a href="social.php" class="card">
                <i class="fas fa-globe"></i>
                <span>Social Studies</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-briefcase"></i>
                <span>Business Management</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-book-open"></i>
                <span>History</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-atom"></i>
                <span>Physics</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-square-root-alt"></i>
                <span>E-Maths</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-vial"></i>
                <span>Chemistry</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-dna"></i>
                <span>Biology</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-laptop-code"></i>
                <span>E-ICT</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-calculator"></i>
                <span>Accounting</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-chart-line"></i>
                <span>Economics</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-money-bill-wave"></i>
                <span>Cost Accounting</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-paint-brush"></i>
                <span>Graphic Design</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-monument"></i>
                <span>Sculpture</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-tshirt"></i>
                <span>Textile Design</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-mug-hot"></i>
                <span>Ceramics</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-utensils"></i>
                <span>Food & Nutrition</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-tshirt"></i>
                <span>Clothing & Textiles</span>
            </a>
            <a href=../Users/under_development.php" class="card">
                <i class="fas fa-home"></i>
                <span>Management in Living</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-landmark"></i>
                <span>Government</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-globe"></i>
                <span>Geography</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-feather-alt"></i>
                <span>Literature in English</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-language"></i>
                <span>French</span>
            </a>
            <a href="../Users/under_development.php" class="card">
                <i class="fas fa-cross"></i>
                <span>Christian Religious Studies (CRS)</span>
            </a>
           
        </section>
    </div>

    <footer>
            <p>&copy; 2025 Edu Dashboard. All rights reserved.</p>
            <p><a href="mailto:oashsdeveloped@gmail.com" style="color: yellow; text-decoration: none;">Feedback & Contact Us</a></p>
    </footer>
<script src="../assets/js/theme.js"></script>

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

        function logout() {
            alert("Logging out...");
            window.location.href = "login.html"; // Redirect to login page
        }
    </script>
</body>
</html>
