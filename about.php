<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - OASHS DE VELOPED PASSCO</title>
    <link rel="icon" type="../assets/1.jpeg" href="assets/OIP.jpeg">
    <link rel="stylesheet" href="../oashs_developed/assets/css/style.css"> <!-- External CSS for better structure -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/poppins.css">
</head>
<body>
    <div class="overlay"></div>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <img src="./assets/OIP.jpeg" alt="Logo">
            </div>
            <button class="menu-toggle">☰</button>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="about.php" class="active">About</a>
                <a href="explore.php">Explore</a>
                <a href="login/login.php">Login</a>
            </nav>
        </header>
        
        <!-- About Section -->
        <section class="about-section">
            <div class="about-content">
                <h1>About OASHS DEVELOPED PASSCO</h1>
                <p>
                    OASHS DEVELOPED PASSCO is dedicated to empowering students with the best resources for academic success. 
                    We provide access to past questions, live Q&A sessions with top teachers, and an interactive study forum to enhance learning experiences.
                </p>
                <h2>Our Mission</h2>
                <p>
                    Our mission is to bridge the gap between students and quality educational resources by offering free and accessible study materials.
                </p>
                <h2>Our Vision</h2>
                <p>
                    We envision a future where every student, regardless of background, has the opportunity to excel academically through technology-driven education.
                </p>
            </div>
        </section>
        
        <!-- Footer -->
        <footer class="footer">
            &copy; 2025 OASHS DEVELOPED PASSCO. All rights reserved. Designed with ❤️ for students. By Bansah Mawuli and 2025/2026 Sci 2 Class
        </footer>
    </div>
    
    <script>
        // Mobile menu toggle
        document.querySelector(".menu-toggle").addEventListener("click", function() {
            document.querySelector(".nav-links").classList.toggle("active");
        });
    </script>
</body>
</html>
