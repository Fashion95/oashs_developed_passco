<?php
include_once '../include/auth_check.php';


?>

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
        <h1><i class="fas fa-globe"></i> Geography- WASSCE Past Questions</h1>
        <p>Select a year to view past questions:</p>
        <div class="year-container">
                <!-- Year Buttons (2000 - Present) -->
                <a href="../pdf/1.pdf" target="_blank" class="year-button">WASSCE 2000</a>
        <a href="../pdf/2.pdf" target="_blank" class="year-button">WASSCE 2001</a>
        <a href="../pdf/2002.pdf" target="_blank" class="year-button">WASSCE 2002</a>
        <a href="../pdf/2003.pdf" target="_blank" class="year-button">WASSCE 2003</a>
        <a href="../pdf/2004.pdf" target="_blank" class="year-button">WASSCE 2004</a>
        <a href="../pdf/2005.pdf" target="_blank" class="year-button">WASSCE 2005</a>
        <a href="../pdf/2006.pdf" target="_blank" class="year-button">WASSCE 2006</a>
        <a href="../pdf/2007.pdf" target="_blank" class="year-button">WASSCE 2007</a>
        <a href="../pdf/2008.pdf" target="_blank" class="year-button">WASSCE 2008</a>
        <a href="../pdf/2009.pdf" target="_blank" class="year-button">WASSCE 2009</a>
        <a href="../pdf/2010.pdf" target="_blank" class="year-button">WASSCE 2010</a>
        <a href="../pdf/2011.pdf" target="_blank" class="year-button">WASSCE 2011</a>
        <a href="../pdf/2012.pdf" target="_blank" class="year-button">WASSCE 2012</a>
        <a href="../pdf/2013.pdf" target="_blank" class="year-button">WASSCE 2013</a>
        <a href="../pdf/2014.pdf" target="_blank" class="year-button">WASSCE 2014</a>
        <a href="../pdf/2015.pdf" target="_blank" class="year-button">WASSCE 2015</a>
        <a href="../pdf/2016.pdf" target="_blank" class="year-button">WASSCE 2016</a>
        <a href="../pdf/2017.pdf" target="_blank" class="year-button">WASSCE 2017</a>
        <a href="../pdf/2018.pdf" target="_blank" class="year-button">WASSCE 2018</a>
        <a href="../pdf/2019.pdf" target="_blank" class="year-button">WASSCE 2019</a>
        <a href="../pdf/2020.pdf" target="_blank" class="year-button">WASSCE 2020</a>
        <a href="../pdf/2021.pdf" target="_blank" class="year-button">WASSCE 2021</a>
        <a href="../pdf/2022.pdf" target="_blank" class="year-button">WASSCE 2022</a>
        <a href="../pdf/2023.pdf" target="_blank" class="year-button">WASSCE 2023</a>
        <a href="../pdf/2024.pdf" target="_blank" class="year-button">WASSCE 2024</a>
        <!-- <a href="../pdf/2025.pdf" target="_blank" class="year-button">WASSCE 2025</a> -->
        <a href="start.php" class="back-button">&#8592; Back to Subjects</a>
    </div>


    <footer style="background: #2E7D32; color: white; text-align: center; padding: 15px; position: fixed; bottom: 0; width: 100%;">
            <p>&copy; 2025 Edu Dashboard. All rights reserved.</p>
            <p><a href="mailto:oashsdeveloped@gmail.com" style="color: yellow; text-decoration: none;">Feedback & Contact Us</a></p>
    </footer>

    <script>
        function toggleSidebar() {
            let sidebar = document.getElementById("sidebar");
            let mainContent = document.getElementById("main-content");
            sidebar.classList.toggle("collapsed");
            if (sidebar.classList.contains("collapsed")) {
                mainContent.style.marginLeft = "60px";
            } else {
                mainContent.style.marginLeft = "250px";
            }
        }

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
