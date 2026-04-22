<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "passco_db"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if (empty($email)) {
        echo "no_email";
        exit;
    }

    $sql = "UPDATE user_signup 
            SET First_name = ?, Last_name = ?, Phone_number = ?, gender = ? 
            WHERE Email = ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "prepare_failed: " . $conn->error;
        exit;
    }

    $stmt->bind_param("sssss", $first, $last, $phone, $gender, $email);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "success";
        } else {
            echo "no_change";
        }
    } else {
        echo "query_failed: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
