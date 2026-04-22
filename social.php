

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
    <div class="container">
        <h1><i class="fas fa-globe"></i> Social Studies - WASSCE Past Questions</h1>
        <p>Select a year to view past questions:</p>
       <div class="year-container" id="yearContainer">
      <p style="text-align:center;">Loading available files...</p>
    </div>

    <a href="start.php" class="back-button">&#8592; Back to Subjects</a>
  </div>
</div>

<footer>
  <p>&copy; 2025 Edu Dashboard. All rights reserved. Designed with ❤️ for students. By Bansah Mawuli</p>
  <p><a href="mailto:oashsdeveloped@gmail.com" style="color:yellow; text-decoration:none;">Feedback & Contact Us</a></p>
</footer>
<script src="../assets/js/theme.js"></script>

<!-- ✅ Fetch Files Dynamically -->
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

document.addEventListener("DOMContentLoaded", () => {
  fetch("fetch_social.php")
    .then(response => response.json())
    .then(data => {
      const container = document.getElementById("yearContainer");
      container.innerHTML = "";

      if (data.status === "success" && data.data.length > 0) {
        data.data.forEach(file => {
          const a = document.createElement("a");
          a.href = "../assets/uploads/" + file.file;
          a.target = "_blank";
          a.className = "year-button";
          a.textContent = "WASSCE " + file.year;
          container.appendChild(a);
        });
      } else {
        container.innerHTML = `<p style="text-align:center;">No Social Studies files uploaded yet.</p>`;
      }
    })
    .catch(err => {
      console.error("Error loading files:", err);
      document.getElementById("yearContainer").innerHTML = `<p style="text-align:center;color:red;">Error loading files.</p>`;
    });
});
</script>
</body>
</html>
