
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
<?php
include'../include/head.php';

?>
<body>
   <?php 
include'../include/side.php';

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
    background: #111827;

    /* 🔥 TAKE 70% OF PAGE WIDTH */
    width: 45%;

    /* keep it clean height */
    min-height: 320px;

    padding: 35px 40px;

    border-radius: 12px;

    /* soft glow */
    box-shadow:
        0 0 12px rgba(56, 189, 248, 0.15),
        0 0 30px rgba(56, 189, 248, 0.10),
        0 25px 60px rgba(0, 0, 0, 0.4);

    border: 1px solid rgba(56, 189, 248, 0.15);

    display: flex;
    flex-direction: column;
    justify-content: center;

    transition: 0.3s ease;
}

/* hover effect */
.box:hover {
    transform: translateY(-3px);
    box-shadow:
        0 0 18px rgba(56, 189, 248, 0.25),
        0 0 45px rgba(56, 189, 248, 0.18),
        0 30px 70px rgba(0, 0, 0, 0.5);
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
        body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #0b1220;
    color: #e5e7eb;
}

/* layout */
.layout {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 260px;
    background: #0f172a;
    border-right: 1px solid #1f2937;
}

.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

/* card */
.card {
    width: 520px;
    background: #111827;
    border: 1px solid #1f2937;
    border-radius: 16px;
    padding: 30px;
}

/* title */
.title {
    font-size: 22px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 20px;
    color: #fbbf24;
}

/* FORM GRID (2 per row) */
form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

/* full width elements */
form input[name="email"],
form input[name="phone"],
form select,
form input[name="password"],
form input[name="confirm_password"],
button {
    grid-column: span 2;
}

/* inputs */
input, select {
    padding: 12px 16px;
    border-radius: 50px; /* 🔥 OVAL EFFECT */
    border: 1px solid #374151;
    background: #0f172a;
    color: white;
    outline: none;
    transition: 0.2s;
    font-size: 14px;
}

/* focus */
input:focus, select:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,0.15);
}

/* button */
button {
    padding: 12px;
    border-radius: 50px; /* 🔥 OVAL BUTTON */
    border: none;
    font-weight: 600;
    cursor: pointer;
    background: linear-gradient(135deg, #38bdf8, #2563eb);
    color: white;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
}

/* messages */
.alert {
    grid-column: span 2;
    padding: 10px;
    border-radius: 12px;
    font-size: 14px;
}

.success {
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border: 1px solid rgba(34,197,94,0.3);
}

.error {
    background: rgba(239,68,68,0.15);
    color: #ef4444;
    border: 1px solid rgba(239,68,68,0.3);
}

/* back link */
.back {
    grid-column: span 2;
    text-align: center;
    margin-top: 10px;
    color: #38bdf8;
    text-decoration: none;
}

/* responsive */
@media (max-width: 900px) {
    form {
        grid-template-columns: 1fr;
    }

    form input,
    form select,
    button {
        grid-column: span 1;
    }
}
    </style>
</head>

<body>

<div class="main">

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

    </div>

</div>
</body>
</html>
