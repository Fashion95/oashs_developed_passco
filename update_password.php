<?php
include '../admin/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST["token"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        die("❌ Passwords do not match.");
    }

    // Hash new password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Update password ONLY if token is still valid
    $update = $conn->prepare("UPDATE user_signup 
        SET password=?, reset_token=NULL, token_expires=NULL
        WHERE reset_token=? AND token_expires > NOW()");
    $update->bind_param("ss", $hashed, $token);
    $update->execute();

    if ($update->affected_rows === 0) {
        die("❌ Invalid or expired token.");
    }

    echo "<h3>✅ Password updated successfully!</h3>";
    echo "<a href='../login/login.php'>Login Now</a>";
}
?>
