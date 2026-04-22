<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "passco_db";

$conn = new mysqli($host, $user, $pass, $dbname);

header("Content-Type: application/json");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

$sql = "SELECT id, file_name, year, subject, file FROM past_questions ORDER BY id DESC";
$result = $conn->query($sql);

$files = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $files[] = [
            "id" => $row["id"],
            "file_name" => $row["file_name"],
            "year" => $row["year"],
            "subject" => $row["subject"],
            "file" => $row["file"]
        ];
    }
    echo json_encode(["status" => "success", "data" => $files]);
} else {
    echo json_encode(["status" => "empty", "message" => "No files found"]);
}

$conn->close();
?>
