<?php
include 'db.php';
session_start();

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];
$password = $data['password'];

$result = mysqli_query($con,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){
    $_SESSION['user'] = $user;
    echo json_encode([
        "status"=>"success",
        "role"=>$user['role'],
        "name"=>$user['name']
    ]);
}else{
    echo json_encode(["status"=>"error"]);
}
?>
