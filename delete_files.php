<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "passco_db");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['id'])) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$id = (int)$data['id'];

/* Get file name */
$stmt = $conn->prepare("SELECT file FROM past_questions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "File not found"]);
    exit;
}

$fileData = $result->fetch_assoc();
$filePath = "../assets/uploads/" . $fileData['file'];

/* Delete DB record */
$deleteStmt = $conn->prepare("DELETE FROM past_questions WHERE id = ?");
$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {

    // Delete physical file
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Delete failed"]);
}
