<?php
// update_file.php

header('Content-Type: application/json');
ini_set('display_errors', 0); // hide errors from output
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "passco_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// Ensure request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

// Check required POST fields
$id = $_POST['id'] ?? '';
$file_name = trim($_POST['file_name'] ?? '');
$year = trim($_POST['year'] ?? '');
$subject = trim($_POST['subject'] ?? '');

if (!$id || !$file_name || !$year || !$subject) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

// Fetch current file info
$sql = "SELECT file FROM past_questions WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$currentFile = $result->fetch_assoc();

if (!$currentFile) {
    echo json_encode(["status" => "error", "message" => "File not found"]);
    exit;
}

$uploadDir = "../assets/uploads/";
$newFileName = $currentFile['file']; // default: keep current PDF

// Handle PDF upload
if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
    $pdf = $_FILES['pdf'];

    // Validate PDF
    if ($pdf['type'] !== "application/pdf") {
        echo json_encode(["status" => "error", "message" => "Only PDF files are allowed"]);
        exit;
    }

    // Delete old PDF if exists
    if (file_exists($uploadDir . $currentFile['file'])) {
        unlink($uploadDir . $currentFile['file']);
    }

    // Save new PDF
    $newFileName = time() . "_" . basename($pdf['name']);
    $targetPath = $uploadDir . $newFileName;
    if (!move_uploaded_file($pdf['tmp_name'], $targetPath)) {
        echo json_encode(["status" => "error", "message" => "Failed to upload PDF"]);
        exit;
    }
}

// Update database
$updateSql = "UPDATE past_questions SET file_name = ?, year = ?, subject = ?, file = ? WHERE id = ?";
$stmt = $conn->prepare($updateSql);
$stmt->bind_param("ssssi", $file_name, $year, $subject, $newFileName, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database update failed"]);
}

$conn->close();
