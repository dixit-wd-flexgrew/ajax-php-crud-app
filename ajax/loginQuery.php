<?php
include("../helpers/validation.php");
include("../config/config.php");


$jsonSTR = json_decode(file_get_contents("php://input"), true);
$email = $jsonSTR["email"] ?? null;
$password = $jsonSTR["password"] ?? null;

$valid = validateLogin($email, $password);

if ($valid['status'] === false) {
    echo json_encode([
        "status" => "error",
        "errors" => $valid['errors']
    ]);
    exit;
}

$sql = "SELECT id, name, email, password, role FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $sql) or die("SQL Query Failed.");

if (mysqli_num_rows($result) === 0) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "email" => "User not found"
        ]
    ]);
    exit;
}

$user = mysqli_fetch_assoc($result);

if (!password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "password" => "Wrong password"
        ]
    ]);
    exit;
}

session_start();
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_id'] = $user['id'];
if ($user['role'] === 'admin') {
    $_SESSION['user_type'] = $user['role'];
}

echo json_encode([
    "status" => "success",
    "redirect" => "../../index.php"
]);
exit;
