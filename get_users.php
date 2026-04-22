<?php
header('Content-Type: application/json');

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "passco_db";

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

/* ---------- INPUT ---------- */
$search = $_GET['search'] ?? '';
$search = "%{$search}%";

/* ---------- PREPARED STATEMENT ---------- */
$sql = "
    SELECT 
        User_id AS user_id,
        First_name,
        Last_name,
        Email
    FROM user_signup
    WHERE 
        User_id LIKE ?
        OR First_name LIKE ?
        OR Last_name LIKE ?
        OR Email LIKE ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Query preparation failed']);
    exit;
}

$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$result = $stmt->get_result();
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$stmt->close();
$conn->close();

/* ---------- OUTPUT ---------- */
echo json_encode($users);
