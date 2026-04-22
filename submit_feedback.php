<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login/login.php");
    exit;
}

if (isset($_POST['send_feedback'])) {

    $conn = new mysqli("localhost", "root", "", "passco_db");

    if ($conn->connect_error) {
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Database connection failed.'
        ];
        header("Location: feedback.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $name    = $_SESSION['first_name'];
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (empty($email) || empty($message)) {

        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'All fields are required.'
        ];

    } else {

        $stmt = $conn->prepare("
            INSERT INTO feedback (user_id, name, email, message)
            VALUES (?, ?, ?, ?)
        ");

        if ($stmt && $stmt->bind_param("isss", $user_id, $name, $email, $message) && $stmt->execute()) {

            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => 'Thank you! Your feedback has been sent.'
            ];

        } else {

            $_SESSION['toast'] = [
                'type' => 'error',
                'message' => 'Failed to send feedback.'
            ];
        }

        if ($stmt) $stmt->close();
    }

    $conn->close();
}

header("Location: feedback.php");
exit;
