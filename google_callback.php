<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include "db.php";

/* Google credentials */
$client_id = "947396340182-ddgi30es9og0m512bh2bqt423rv64vj6.apps.googleusercontent.com";
$client_secret = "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";
$redirect_uri = "http://localhost/project/google_callback.php";

/* STEP 1: Check auth code */
if (!isset($_GET['code'])) {
    die("Authorization code not received");
}

$code = $_GET['code'];

/* STEP 2: Get access token using cURL (IMPORTANT) */
$ch = curl_init("https://oauth2.googleapis.com/token");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    "code" => $code,
    "client_id" => $client_id,
    "client_secret" => $client_secret,
    "redirect_uri" => $redirect_uri,
    "grant_type" => "authorization_code"
]));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("cURL Error: " . curl_error($ch));
}

curl_close($ch);

$token = json_decode($response, true);

if (!isset($token['access_token'])) {
    echo "<pre>";
    print_r($token);
    die("Access token not received");
}

$access_token = $token['access_token'];

/* STEP 3: Fetch user info */
$user_info = file_get_contents(
    "https://www.googleapis.com/oauth2/v2/userinfo?access_token=" . $access_token
);

$user = json_decode($user_info, true);

/* STEP 4: Extract user data */
if (!isset($user['email'])) {
    die("Failed to get user email");
}

$email = $user['email'];
$name = $user['name'] ?? "Google User";
$google_id = $user['id'];

/* STEP 5: Insert or login user */
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

if (!$check) {
    die("DB error: " . mysqli_error($con));
}

if (mysqli_num_rows($check) == 0) {
    mysqli_query(
        $conn,
        "INSERT INTO users (name, email, google_id)
         VALUES ('$name', '$email', '$google_id')"
    );
}

/* STEP 6: Create session */
$_SESSION['user_email'] = $email;
$_SESSION['user_name'] = $name;

/* STEP 7: Redirect */
header("Location: index.php");
exit;
