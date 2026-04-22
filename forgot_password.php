<?php
include '../admin/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e8f0ff, #f7faff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .box {
        width: 420px;
        padding: 40px 35px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.6s ease;
        text-align: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .box h2 {
        margin-bottom: 10px;
        font-size: 26px;
        color: #003c8f;
    }

    .box p {
        color: #555;
        font-size: 15px;
        margin-bottom: 20px;
    }

    input {
        width: 100%;
        padding: 14px;
        margin: 10px 0 20px 0;
        border: 1px solid #bcd0ff;
        border-radius: 10px;
        font-size: 16px;
        transition: 0.3s ease;
        background: #f9fbff;
    }

    input:focus {
        border-color: #0048ff;
        outline: none;
        box-shadow: 0 0 6px rgba(0, 78, 255, 0.3);
    }

    button {
        width: 100%;
        padding: 14px;
        background: #0048ff;
        color: white;
        font-size: 17px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s ease;
    }

    button:hover {
        background: #0036c7;
        transform: translateY(-2px);
    }

    .back-link {
        display: block;
        margin-top: 20px;
        text-decoration: none;
        color: #003c8f;
        font-weight: 500;
        transition: 0.3s;
    }

    .back-link:hover {
        text-decoration: underline;
        color: #001f77;
    }

    @media(max-width: 480px) {
        .box {
            width: 90%;
            padding: 30px 20px;
        }
    }
</style>

</head>

<body>

<div class="box">
    <h2>Forgot Password</h2>
    <p>Enter your email address to receive a secure password reset link.</p>

    <form action="process_forgot_password.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email..." required>
        <button type="submit">Send Reset Link</button>
    </form>

    <a class="back-link" href="../login/login.php">← Back to Login</a>
</div>

</body>
</html>
