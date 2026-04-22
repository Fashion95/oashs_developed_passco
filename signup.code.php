<?php
if (isset($_POST['submit_btn'])) {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "passco_db");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get form data safely
    $firstname   = trim($_POST['firstname']);
    $lastname    = trim($_POST['lastname']);
    $email       = trim($_POST['email']);
    $phonenumber = trim($_POST['phone']);
    $gender      = trim($_POST['gender']);
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Check if email or phone already exists
    $check_stmt = $conn->prepare("SELECT Email, Phone_number FROM user_signup WHERE Email = ? OR Phone_number = ?");
    $check_stmt->bind_param("ss", $email, $phonenumber);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        // Determine which exists
        $check_stmt->bind_result($existingEmail, $existingPhone);
        $check_stmt->fetch();

        $message = '';
        if ($existingEmail === $email) {
            $message = 'This email is already registered. Please login.';
        } elseif ($existingPhone === $phonenumber) {
            $message = 'This phone number is already registered. Please login.';
        }

        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'User Already Exists!',
                    text: '{$message}',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '../login/login.php';
                });
            });
        </script>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO user_signup (First_name, Last_name, Email, Phone_number, gender, Password) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $firstname, $lastname, $email, $phonenumber, $gender, $password);
            if ($stmt->execute()) {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Your account has been created successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '../login/login.php';
                        });
                    });
                </script>";
            } else {
                echo "<script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                </script>";
            }
            $stmt->close();
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Database error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>";
        }
    }

    $check_stmt->close();
    $conn->close();
}
?>

<!-- Include SweetAlert2 -->
<script src="../assets/js/sweetalert2.all.min.js"></script>
