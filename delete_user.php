<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "passco_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['email'])){
    $email = $conn->real_escape_string($_POST['email']);
    $sql = "DELETE FROM user_signup WHERE Email='$email'";
    if($conn->query($sql) === TRUE){
        echo "success";
    } else {
        echo "error";
    }
}
?>
