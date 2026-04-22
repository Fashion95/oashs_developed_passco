<?php
include '../admin/db_connect.php';

if (!isset($_GET["token"])) {
    die("❌ Invalid request.");
}

$token = $_GET["token"];

// Validate the token + expiry time
$query = $conn->prepare("SELECT * FROM user_signup WHERE reset_token=? AND token_expires > NOW()");
$query->bind_param("s", $token);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("❌ Invalid or expired token. Request a new one.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<style>
body { font-family: Arial; background:#f5f7fb; display:flex; justify-content:center; align-items:center; height:100vh; }
.box { width:400px; padding:30px; background:white; border-radius:12px; box-shadow:0 0 10px #ddd; text-align:center; }
input { width:100%; padding:12px; margin:12px 0; border:1px solid #ccc; border-radius:8px; }
button { width:100%; padding:12px; background:#008000; color:white; border:none; border-radius:8px; cursor:pointer; font-size:16px; }
</style>
</head>

<body>
<div class="box">
    <h2>Reset Password</h2>

    <form action="update_password.php" method="POST">
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        
        <input type="password" name="password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>

        <button type="submit">Update Password</button>
    </form>
</div>
</body>
</html>
