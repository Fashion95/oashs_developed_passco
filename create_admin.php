<?php
session_start();
require 'db_connect.php';

// 🔒 Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit();
}

$message = "";

if (isset($_POST['create_admin'])) {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $gender     = $_POST['gender'];
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];

    // Check password match
    if ($password !== $confirm) {
        $message = "Passwords do not match ❌";
    } else {

        // Check if user already exists
        $check = $conn->prepare("SELECT User_id FROM user_signup WHERE Email = ? OR Phone_number = ?");
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "User already exists ❌";
        } else {

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new ADMIN user
            $stmt = $conn->prepare("
                INSERT INTO user_signup 
                (First_name, Last_name, Email, Phone_number, gender, Password, role)
                VALUES (?, ?, ?, ?, ?, ?, 'admin')
            ");

            $stmt->bind_param(
                "ssssss",
                $first_name,
                $last_name,
                $email,
                $phone,
                $gender,
                $hashedPassword
            );

            if ($stmt->execute()) {
                $message = "New Admin created successfully ✅";
            } else {
                $message = "Error creating admin ❌";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: #1e293b;
            padding: 25px;
            border-radius: 10px;
            width: 360px;
        }

        h2 {
            text-align: center;
            color: #38bdf8;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #38bdf8;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .msg {
            text-align: center;
            margin-bottom: 10px;
            color: #4ade80;
        }

        a {
            display: block;
            margin-top: 10px;
            text-align: center;
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Create Admin</h2>

    <?php if ($message): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="first_name" placeholder="First Name" required>

        <input type="text" name="last_name" placeholder="Last Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit" name="create_admin">Create Admin</button>

    </form>

    <a href="../Admin/admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>