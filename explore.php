<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore - OASHS Developed Passco</title>
    <link rel="icon" type="../assets/1.jpeg" href="assets/OIP.jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="../assets/css/poppins.css" >
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <script src="https://kit.fontawesome.com/YOUR-FONT-AWESOME-KIT.js" crossorigin="anonymous"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: url('./assets/f.jpeg') no-repeat center center/cover;
            color: white;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.694);
            z-index: -1;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            background: green;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .logo img {
            width: 50px;
        }
        .menu-toggle {
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            display: none;
        }
        .nav-links {
            display: flex;
            gap: 15px;
        }
        .nav-links a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: color 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #FFEB3B;
        }
        .explore-section {
            text-align: center;
            padding: 100px 20px 60px;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            margin: 70px auto 50px;
            max-width: 90%;
            animation: fadeIn 1.5s ease-in-out;
            margin-bottom:20px;
        }
        .explore-grid {
           
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            justify-content: center;
        }
        .explore-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .explore-card:hover {
            transform: scale(1.05);
            box-shadow: 0px 8px 20px rgba(255, 255, 255, 0.2);
        }
        .explore-card i {
            font-size: 40px;
            color: #FFEB3B;
            margin-bottom: 10px;
        }
        .footer {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            text-align: center;
            color: white;
            margin-top: 50px;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 50px;
                left: 0;
                background: rgba(0, 0, 0, 0.9);
                width: 100%;
                padding: 10px 0;
            }
            .nav-links.active {
                display: flex;
            }
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <header class="header">
        <div class="logo">
            <img src="assets/OIP.jpeg" alt="Logo">
        </div>
        <button class="menu-toggle">☰</button>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="explore.php" class="active">Explore</a>
            <a href="login/login.php">Login</a>
        </nav>
    </header>


    <section class="explore-section">
        <h2>Explore Our Features</h2>
        <p>Discover the best tools to enhance your learning experience.</p><br>
        <div class="explore-grid">
            <div class="explore-card">
                <i class="fas fa-book-open"></i>
                <h3>Past Questions</h3>
                <p>Access real WAEC past questions with solutions.</p>
            </div>
            <div class="explore-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Live Q&A</h3>
                <p>Get expert answers from top SHS teachers.</p>
            </div>
            <div class="explore-card">
                <i class="fas fa-users"></i>
                <h3>Study Forums</h3>
                <p>Engage in group discussions & peer learning.</p>
            </div>
            <div class="explore-card">
                <i class="fas fa-bullhorn"></i>
                <h3>School Updates</h3>
                <p>Stay informed with school announcements.</p>
            </div>
            <div class="explore-card">
                <i class="fas fa-chart-line"></i>
                <h3>Performance Tracking</h3>
                <p>Monitor your academic progress effectively.</p>
            </div>
            <div class="explore-card">
                <i class="fas fa-globe"></i>
                <h3>Online Resources</h3>
                <p>Access a variety of study materials and guides.</p>
            </div>
        </div>
    </section>
    <footer class="footer">
        <p>&copy; 2025 OASHS Developed Passco. All rights reserved.</p>
        <p>Designed with ❤️ for students. By Bansah Mawuli &reg;</p>
    </footer>

    <script>
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    </script>
</body>
</html>
