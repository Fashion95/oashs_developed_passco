<?php


// If user is NOT logged in → redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: admin_login.php");
    exit();
}


?>
