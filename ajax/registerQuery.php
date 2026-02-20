<?php
include("../helpers/validation.php");
include("../config/config.php");


$jsonSTR = json_decode(file_get_contents("php://input"), true);
$name = $jsonSTR["name"] ?? null;
$email = $jsonSTR["email"] ?? null;
$password = $jsonSTR["password"] ?? null;

$valid = validateRegister($name, $email, $password);

if ($valid['status'] === false) {
    echo json_encode([
        "status" => "error",
        "errors" => $valid['errors']
    ]);
    exit;
}

$checkSql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
$checkRes = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkRes) > 0) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "email" => "Email already registered"
        ]
    ]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$insertSql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashedPassword', 'user')";

if (!mysqli_query($conn, $insertSql)) {
    echo json_encode([
        "status" => "error",
        "message" => "Registration failed"
    ]);
    exit;
}


$user_id = mysqli_insert_id($conn);


session_start();
$_SESSION['user_name'] = $name;
$_SESSION['user_id'] = $user_id;


echo json_encode([
    "status" => "success",
    "redirect" => "../../index.php"
]);
exit;
