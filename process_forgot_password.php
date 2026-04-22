<?php
include '../admin/db_connect.php';

$message = '';
$link = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // Check if email exists
    $query = $conn->prepare("SELECT * FROM user_signup WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 0) {
        $message = "❌ Email not found.";
    } else {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $update = $conn->prepare("UPDATE user_signup SET reset_token=?, token_expires=? WHERE email=?");
        $update->bind_param("sss", $token, $expires, $email);
        $update->execute();
        $link = "http://localhost/oashs_developed/forgot_password/reset_password.php?token=$token";
        $message = "✅ Reset link generated!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f6fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    /* Card Container */
    .card {
        background: #fff;
        padding: 50px 40px;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 420px;
        transition: all 0.3s ease;
    }

    .card h2 {
        margin-bottom: 10px;
        font-size: 28px;
        font-weight: 600;
        color: #2c3e50;
    }

    .card p.subtitle {
        margin-bottom: 30px;
        color: #7f8c8d;
        font-size: 15px;
    }

    /* Form */
    .form-group {
        text-align: left;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #34495e;
    }

    input[type="email"] {
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #d1d9e6;
        font-size: 16px;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input[type="email"]:focus {
        outline: none;
        border-color: #4a90e2;
        box-shadow: 0 0 5px rgba(74,144,226,0.3);
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background-color: #4a90e2;
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    button:hover {
        background-color: #357ab8;
        transform: translateY(-2px);
    }

    /* Messages */
    .message {
        margin-top: 25px;
        padding: 14px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 15px;
    }

    .error {
        background-color: #fdecea;
        color: #d93025;
        border-left: 4px solid #d93025;
    }

    .success {
        background-color: #e6f4ea;
        color: #188038;
        border-left: 4px solid #188038;
    }

    a.reset-link {
        display: block;
        margin-top: 10px;
        color: #4a90e2;
        text-decoration: none;
        word-break: break-word;
        font-weight: 500;
    }

    a.reset-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .card {
            padding: 35px 20px;
        }
        h2 { font-size: 24px; }
    }
</style>
</head>
<body>
    <!-- <div class="card">
        <h2>Forgot Password</h2>
        <p class="subtitle">Enter your registered email address to receive a password reset link.</p> -->
        <form method="POST" action="">
             <!-- <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="yourname@example.com" required>
            </div> 
            <button type="submit">Send Reset Link</button> -->
        </form>

        <?php if($message): ?>
            <div class="message <?php echo $link ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
                <?php if($link): ?>
                    <a href="<?php echo $link; ?>" class="reset-link"><?php echo $link; ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
