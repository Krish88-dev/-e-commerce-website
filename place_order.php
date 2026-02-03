<?php
include 'db.php';
$data = json_decode(file_get_contents("php://input"), true);
if(isset($data['email'])) {
    $stmt = $conn->prepare("INSERT INTO orders (customer_email, total_amount) VALUES (?, ?)");
    $stmt->bind_param("sd", $data['email'], $data['total']);
    if($stmt->execute()) echo json_encode(["status" => "success"]);
    else echo json_encode(["status" => "error"]);
}
?>