<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

// Get the password sent from JavaScript
$data = json_decode(file_get_contents("php://input"), true);
$password = $data['password'];

// Check against the database
// Note: We are checking if ANY admin has this password. 
// If you want to check a specific email, we'd need an email input too.
$stmt = $conn->prepare("SELECT * FROM admins WHERE password = ?");
$stmt->bind_param("s", $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['admin_logged_in'] = true; // Success!
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Wrong Password!"]);
}
?>