<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "passco_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$search = $conn->real_escape_string($search);

$sql = "SELECT * FROM user_signup 
        WHERE User_id LIKE '%$search%'
        OR First_name LIKE '%$search%' 
        OR Last_name LIKE '%$search%' 
        OR Email LIKE '%$search%'";

$result = $conn->query($sql);
$users = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

echo json_encode($users);
?>
