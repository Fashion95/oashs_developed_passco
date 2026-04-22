<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - OASHS DEVELOPED PASSCO</title>
    <link rel="icon" type="../assets/1.jpeg" href="../assets/OIP.jpeg">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: white;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            padding: 20px;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #2E7D32;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .back-button:hover {
            background: #1B5E20;
        }
        .login-container {
            background: #f9f9f9;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 360px;
        }
        .login-container h2 {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #2E7D32;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 16px;
            background: white;
            color: #333;
        }
        .input-group input::placeholder {
            color: #aaa;
        }
        .login-button {
            width: 100%;
            padding: 14px;
            background: #2E7D32;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s, box-shadow 0.3s;
        }
        .login-button:hover {
            background: #1B5E20;
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(46, 125, 50, 0.3);
        }
        .forgot-password {
            margin-top: 15px;
            font-size: 14px;
        }
        .forgot-password a {
            color: #2E7D32;
            text-decoration: none;
            font-weight: bold;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .back-button {
                top: 10px;
                left: 10px;
                padding: 8px 16px;
                font-size: 14px;
            }
            .login-container {
                padding: 30px;
            }
            .login-button {
                padding: 12px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <a href="../index.php" class="back-button">&#8592; Home</a>
    <div class="login-container">
        <h2>Login</h2>
        <form action="login.code.php" method="POST">

    <div class="input-group">
        <input type="text" name="username" required placeholder="E-mail or Phone Number">
    </div>

    <div class="input-group">
        <input type="password" id="password" name="password" required placeholder="Password">
    </div>

    <button type="submit" name="login_btn" class="login-button">Login</button>

</form>
        <div class="forgot-password">
        <a href="../forgot_password/forgot_password.php">Forgot Password?</a>
            <p>Don't have an account? <a href="../signup/sign_up.php">Create Account</a></p>
        </div>
    </div>
    <!-- Include SweetAlert2 -->
<script src="../assets/js/sweetalert2.all.min.js"></script>

<script>
    funtion togglePassword() {
        const passField = document.getElementById("password");
        if (passField = document.type === "password") {
            passField.type = "text";
        } else {
            passsField.type = "password";
        }
    }
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($alert_type)): ?>
        Swal.fire({
            title: '<?php echo $alert_title; ?>',
            text: '<?php echo $alert_text; ?>',
            icon: '<?php echo $alert_type; ?>',
            confirmButtonText: 'OK',
            width: '90%',          // responsive width
            padding: '1.5rem',
        }).then(() => {
            <?php if (!empty($redirect_url)): ?>
                window.location.href = '<?php echo $redirect_url; ?>';
            <?php endif; ?>
        });
    <?php endif; ?>
});
</script>

</body>
</html>
