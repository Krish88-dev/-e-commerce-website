<?php
session_start();
include "db.php";

$email = $_POST['email'];

/* Only allow Gmail */
if (!str_ends_with($email, "@gmail.com")) {
    die("Only Gmail allowed");
}

/* Check user */
$check = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($con,
        "INSERT INTO users (email, name)
         VALUES ('$email','Google User')");
}

/* Login */
$_SESSION['user_email'] = $email;
header("Location: index.php");
exit;
