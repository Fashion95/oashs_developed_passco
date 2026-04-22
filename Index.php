<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OASHS DEVELOPED PASSCO</title>
    <link rel="icon" type="../assets/1.jpeg" href="assets/OIP.jpeg"> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="../assets/css/poppins.css">
<link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <style>
        /* General Styles */
 /* General Styles */
 * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: url('./assets/f.jpeg') no-repeat center center/cover;
            color: white;
            overflow-x: hidden;
            position: relative;
        }
        
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(6, 5, 5, 0.86);
            z-index: -1;
        }
        .container {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: rgba(46, 125, 50, 0.9);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .logo img {
            height: 50px;
        }
        .menu-toggle {
            display: none;
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }
        .nav-links {
            display: flex;
            gap: 20px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: color 0.3s ease-in-out;
        }

        .nav-links .active{
            color: #FFEB3B;
        }
        .nav-links a:hover {
            color: #FFEB3B;
        }

        /* Hero Section */
        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
           padding-top: 2.3rem;
            width: 100%;
        }
        .hero-content {
            max-width: 800px;
            padding: 5rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            animation: fadeIn 1.5s ease-in-out;
        }
        .hero h1 {
            font-size: 3.2rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .typing-text {
            font-size: 24px;
            font-weight: bold;
            color: #FFEB3B;
            min-height: 30px;
            white-space: nowrap;
            overflow: hidden;
            border-right: 3px solid white;
            display: inline-block;
            animation: blink 0.7s infinite alternate;
        }
        @keyframes blink {
            50% {
                border-color: transparent;
            }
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
        .hero p {
            font-size: 18px;
            margin-top: 10px;
            margin-bottom:4.4rem;
        }
        .cta-button {
            display: inline-block;
            padding: 12px 24px;
            background: #FFEB3B;
            color: #2E7D32;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
        }
        .cta-button:hover {
            background: #FDD835;
            transform: scale(1.05);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                right: 0;
                background: rgba(46, 125, 50, 0.9);
                width: 100%;
                text-align: center;
                padding: 10px 0;
            }
            .nav-links.active {
                display: flex;
            }
            .nav-links a {
                display: block;
                padding: 10px;
            }
            .hero h1 {
                font-size: 2rem !important;
            }
            .hero p {
                font-size: 16px;
            }
        }



    .features {
        text-align: center;
        padding: 80px 20px;
        background: rgba(0, 0, 0, 0.5); /* Dark overlay effect */
        backdrop-filter: blur(10px);
        border-radius: 20px;
        margin: 50px auto;
        max-width: 90%;
    }

    .features h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #FFEB3B;
    }

    .features p {
        font-size: 18px;
        margin-bottom: 40px;
        color: #f1f1f1;
    }

    .feature-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* Three items per row */
        gap: 1rem;
        justify-content: center;
        align-items: stretch;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.15);
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0px 5px 15px rgba(255, 255, 255, 0.1);
        margin: 1rem;
        background-color: #7B9D6E;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 8px 20px rgba(255, 255, 255, 0.2);
    }

    .feature-card i {
        font-size: 40px;
        color: #FFEB3B;
        margin-bottom: 10px;
    }

    .feature-card h3 {
        font-size: 20px;
        margin-bottom: 10px;
        font-weight: bold;
        color: #FFEB3B;
    }

    .feature-card p {
        font-size: 16px;
        color: #e0e0e0;
        line-height: 1.5;
    }
    /* ===== RESET ===== */
#main-content {
  display: none;
}

/* ===== PRELOADER ===== */
#preloader {
  position: fixed;
  inset: 0;
  background: linear-gradient(135deg, #020024, #090979, #00d4ff);
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  z-index: 10000;
  color: #fff;
  font-family: 'Segoe UI', sans-serif;
}

/* Logo */
.logo-box img {
  width: 90px;
  animation: pulse 1.5s infinite;
  margin-bottom: 20px;
}

@keyframes pulse {
  0% { transform: scale(1); opacity: .7; }
  50% { transform: scale(1.1); opacity: 1; }
  100% { transform: scale(1); opacity: .7; }
}

/* Percentage */
.progress-text {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 15px;
}

/* Progress Bar */
.progress-bar {
  width: 250px;
  height: 8px;
  background: rgba(255,255,255,.2);
  border-radius: 20px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  width: 0%;
  background: #fff;
  transition: width .2s ease;
}

/* Exit animation */
.preloader-hide {
  opacity: 0;
  transform: scale(1.1);
  transition: all .6s ease;
}




    /* Responsive Design */
    @media (max-width: 900px) {
        .feature-list {
            grid-template-columns: repeat(2, 1fr); /* Two items per row on tablets */
        }
    }

    @media (max-width: 600px) {
        .feature-list {
            grid-template-columns: repeat(1, 1fr); /* One item per row on small screens */
        }
    }

    /* Responsive Design */
    /* @media (max-width: 768px) {
        .features {
            padding: 60px 10px;
        }
        .feature-list {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
    } */
        /* Footer */
        .footer {
            width: 100%;
            background: rgba(0, 0, 0, 0.9);
            color: #FFEB3B;
            text-align: center;
            padding: 15px;
            font-weight: bold;
            font-size: 14px;
            border-top: 3px solid #2E7D32;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                right: 0;
                background: rgba(46, 125, 50, 0.9);
                width: 100%;
                text-align: center;
                padding: 10px 0;
            }
            .nav-links.active {
                display: flex;
            }
            .nav-links a {
                display: block;
                padding: 10px;
            }
            .hero h1 {
                font-size: 24px;
            }
            .hero p {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
   <!-- ===== PRELOADER ===== -->
<div id="preloader">
  <div class="logo-box">
    <img src="./assets/logo.png" alt="Logo">
  </div>

  <div class="progress-text">
    <span id="percent">0%</span>
  </div>

  <div class="progress-bar">
    <div class="progress-fill"></div>
  </div>
</div>
<div id="main-content" style="display:none;">
    <div class="overlay"></div>
    <div class="container">
        <div class="header">
            <div class="logo">
                <img src="assets/OIP.jpeg" alt="Logo">
            </div>
            <button class="menu-toggle">☰</button>
            <nav class="nav-links">
                <a href="#home" class="active">Home</a>
                <a href="about.php">About</a>
                <a href="explore.php">Explore</a>
                <a href="login/login.php">Login</a>
            </nav>
        </div>
        <div class="hero" id="home">
            <div class="hero-content">
                <h1>UNLOCK SUCCESS WITH OASHS DEVELOPED PASSCO!</h1>
                <div class="typing-text" id="typing-text"></div>
                <p>Empowering students with free resources, past questions, and expert guidance.</p>
                <a href="explore.php" class="cta-button">Explore Now</a>
                <a href="./signup/sign_up.php" class="cta-button">Register Now</a>
            </div>
        </div>
    </div>
        <section class="features">
            <h2 ">Why Choose Us?</h2>
            <p>Empowering students with the best resources for academic success.</p>
        
            <div class="feature-list">
                <div class="feature-card">
                    <i class="fas fa-book-open"></i>
                    <h3>Past Questions</h3>
                    <p>Access real WAEC past questions with solutions.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Live Q&A</h3>
                    <p>Get expert answers from top SHS teachers.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Study Forums</h3>
                    <p>Engage in group discussions & peer learning.</p>
                </div>
            </div>
        
            <div class="feature-list">
                <div class="feature-card">
                    <i class="fas fa-bullhorn"></i>
                    <h3>Educational Updates</h3>
                    <p>Stay informed with all education related announcements.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Performance Tracking</h3>
                    <p>Monitor your academic progress effectively.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-globe"></i>
                    <h3>Online Resources</h3>
                    <p>Access a variety of study materials and guides.</p>
                </div>
            </div>
        </section>
        
        
        
        <div class="footer">&copy; 2025 OASHS DEVELOPED PASSCO. All rights reserved. Designed with ❤️ for students. By Bansah Mawuli and 2025/2026 Sci 2 Class</div>
       
    </div>
    <script>
         let percent = 0;
  const percentText = document.getElementById("percent");
  const progressFill = document.querySelector(".progress-fill");
  const preloader = document.getElementById("preloader");
  const mainContent = document.getElementById("main-content");

  const loading = setInterval(() => {
    percent++;
    percentText.innerText = percent + "%";
    progressFill.style.width = percent + "%";

    if (percent >= 100) {
      clearInterval(loading);

      setTimeout(() => {
        preloader.classList.add("preloader-hide");

        setTimeout(() => {
          preloader.style.display = "none";
          mainContent.style.display = "block";
        }, 600);
      }, 300);
    }
  }, 20);
       // Mobile menu toggle
       document.querySelector(".menu-toggle").addEventListener("click", function() {
            document.querySelector(".nav-links").classList.toggle("active");
        });

        // Typing effect
        const textArray = [
            "Get WAEC Past Questions.",
            "Join Live Q&A Sessions.",
            "Study with Top SHS Teachers.",
            "Stay Updated On Educational News.",
        ];
        let textIndex = 0;
        let charIndex = 0;
        const typingText = document.getElementById("typing-text");

        function typeEffect() {
            if (charIndex < textArray[textIndex].length) {
                typingText.textContent += textArray[textIndex].charAt(charIndex);
                charIndex++;
                setTimeout(typeEffect, 100);
            } else {
                setTimeout(eraseEffect, 1500);
            }
        }

        function eraseEffect() {
            if (charIndex > 0) {
                typingText.textContent = textArray[textIndex].substring(0, charIndex - 1);
                charIndex--;
                setTimeout(eraseEffect, 50);
            } else {
                textIndex = (textIndex + 1) % textArray.length;
                setTimeout(typeEffect, 500);
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            setTimeout(typeEffect, 1000);
        });
    </script>
    <script src="https://kit.fontawesome.com/YOUR-FONT-AWESOME-KIT.js" crossorigin="anonymous"></script>

</body>
</html>
