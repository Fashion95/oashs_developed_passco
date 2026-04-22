<?php
session_start();

if (isset($_POST['login_btn'])) {

    // Database connection
    $conn = new mysqli("localhost", "root", "", "passco_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get input
    $username = trim($_POST['username']); // email or phone
    $password = $_POST['password'];

    // Prepare SQL (NOW includes role)
    $stmt = $conn->prepare("
        SELECT User_id, First_name, Password, role
        FROM user_signup
        WHERE Email = ? OR Phone_number = ?
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $stmt->bind_result($user_id, $first_name, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {

            // Set session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['role'] = $role;

            echo "
            <script src='../assets/js/sweetalert2.all.min.js'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Login Successful!',
                        text: 'Welcome back, $first_name!',
                        icon: 'success',
                        confirmButtonText: 'Continue'
                    }).then(() => {

                        if ('$role' === 'admin') {
                            window.location.href = '../Admin/admin_dashboard.php';
                        } else {
                            window.location.href = '../Users/user_dashboard.php';
                        }

                    });
                });
            </script>
            ";
            exit();

        } else {

            echo "
            <script src='../assets/js/sweetalert2.all.min.js'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Login Failed!',
                        text: 'Incorrect password. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '../login/login.php';
                    });
                });
            </script>
            ";
            exit();
        }

    } else {

        echo "
        <script src='../assets/js/sweetalert2.all.min.js'></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'User Not Found!',
                    text: 'No account found with this email or phone number.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '../login/login.php';
                });
            });
        </script>
        ";
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>