
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coming Soon!</title>

  <!-- Font Awesome + Google Fonts -->
  <link rel="stylesheet" href="../assets/css/fontawesome.css">
  <link rel="stylesheet" href="../assets/css/poppins.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: white;
      display: flex;
      align-items: center;                                      
      justify-content: center;
      height: 100vh;
      overflow: hidden;
    }

    .container {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(15px);
      border-radius: 25px;
      padding: 50px 40px;
      text-align: center;
      box-shadow: 0 0 30px rgba(0,0,0,0.3);
      max-width: 500px;
      width: 90%;
      position: relative;
      animation: float 3s ease-in-out infinite;
    }

    /* Floating animation */
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    .container i {
      font-size: 80px;
      color: #ffd700;
      margin-bottom: 20px;
      animation: rotate 5s linear infinite;
    }

    /* Rotating icon */
    @keyframes rotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    h1 {
      font-size: 28px;
      margin-bottom: 10px;
      animation: fadeIn 2s ease forwards;
    }

    p {
      font-size: 16px;
      opacity: 0.9;
      animation: fadeIn 3s ease forwards;
    }

    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background: #fff;
      color: #333;
      font-weight: 600;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
      animation: fadeIn 4s ease forwards;
    }

    .btn:hover {
      background: #ffd700;
      color: #000;
      transform: scale(1.1);
    }

    /* Fade in animation */
    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Animated background circles */
    .circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(255,255,255,0.05);
      animation: move 20s linear infinite;
      z-index: 0;
    }

    @keyframes move {
      0% { transform: translateY(0) rotate(0deg); }
      100% { transform: translateY(-1000px) rotate(360deg); }
    }

    .circle:nth-child(1) {
      width: 200px;
      height: 200px;
      bottom: -50px;
      left: -50px;
      animation-duration: 25s;
    }

    .circle:nth-child(2) {
      width: 150px;
      height: 150px;
      bottom: 100px;
      right: -75px;
      animation-duration: 30s;
    }

    .circle:nth-child(3) {
      width: 300px;
      height: 300px;
      bottom: -150px;
      right: -150px;
      animation-duration: 35s;
    }

    @media (max-width: 600px) {
      h1 { font-size: 24px; }
      p { font-size: 14px; }
      .container i { font-size: 60px; }
    }
  </style>
</head>
<body>

  <!-- Animated background circles -->
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>

  <div class="container">
    <i class="fas fa-tools"></i>
    <h1>Feature Under Development</h1>
    <p>We’re working hard to bring you this feature soon. Stay tuned!</p>
    <a href="../Users/user_dashboard.php" class="btn"><i class="fas fa-home"></i> Go Back Home</a>
  </div>

</body>
</html>
