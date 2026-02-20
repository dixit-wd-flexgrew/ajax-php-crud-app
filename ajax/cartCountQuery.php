<?php
require("../config/config.php");

session_start();

$userId = $_SESSION['user_id'] ?? 1;
$sessionId = session_id();


// $productId = $_POST['product_id'] ?? null;
// $qty = (int) ($_POST['quantity'] ?? 1);

if ($userId > 1) {
    $sql = "SELECT SUM(quantity) AS total_cart_product FROM cart WHERE user_id = '$userId'";
    // COUNT(DISTINCT product_id)
} else if ($userId == 1) {
    $sql = "SELECT SUM(quantity) AS total_cart_product FROM cart WHERE user_id = '$userId' AND session_id = '$sessionId'";
}

$result = mysqli_query($conn, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        "status" => "success",
        "qty" => (int) ($row['total_cart_product'] ?? 0)
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to get cart count"
    ]);
}
