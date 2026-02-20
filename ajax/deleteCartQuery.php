<?php 
require("../config/config.php");


session_start();

$userId = $_SESSION['user_id'] ?? 1;
$sessionId = session_id();

$cartId = $_POST['cart_id'] ?? null;


if(!$cartId) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid cart"
    ]);
    exit;
}

$sql = null;
if($userId == 1) {
    $sql = "DELETE FROM cart WHERE id = '{$cartId}' AND session_id = '{$sessionId}'";
} else if ($userId > 1) {
    $sql = "DELETE FROM cart WHERE id = '{$cartId}'";
}


$result = mysqli_query($conn, $sql) or die("SQL Query failed");

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "Can't add to cart."
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "message" => "remove success",
    'run' => true,
]);
exit;


?>