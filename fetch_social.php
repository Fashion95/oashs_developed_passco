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
header('Content-Type: application/json');


$response = ["status" => "error", "data" => []];

// Fetch all Science subject files
$sql = "SELECT * FROM past_questions WHERE subject = 'Social Studies' ORDER BY year DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $files = [];
    while ($row = $result->fetch_assoc()) {
        $files[] = [
            "id" => $row['id'],
            "file" => $row['file'],
            "year" => $row['year'],
            "subject" => $row['subject']
        ];
    }
    $response["status"] = "success";
    $response["data"] = $files;
}

echo json_encode($response);
?>
