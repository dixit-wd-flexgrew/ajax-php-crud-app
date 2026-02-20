<?php
require("../config/config.php");


session_start();

$userId = $_SESSION['user_id'] ?? 1;
$sessionId = session_id();

$productId = $_POST['product_id'] ?? null;
$qty = (int) ($_POST['quantity'] ?? 1);
$mode = $_POST['mode'] ?? 'add';


if (!$productId) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid product"
    ]);
    exit;
}


$sql = null;

if ($mode === 'add') {
    $checkSql = null;
    if ($userId == 1) {
        $checkSql = "SELECT id, session_id, quantity FROM cart WHERE product_id = '$productId' AND user_id = '$userId' AND session_id = '$sessionId' LIMIT 1";
    } else if ($userId > 1) {
        $checkSql = "SELECT id, quantity FROM cart WHERE product_id = '$productId' AND user_id = '$userId' LIMIT 1";
    }

    $checkRes = mysqli_query($conn, $checkSql);

    if (mysqli_num_rows($checkRes) > 0) {
        $row = mysqli_fetch_assoc($checkRes);
        $newQty = $row['quantity'] + $qty;
        if ($userId == 1) {
            $sql = "UPDATE cart SET quantity = '$newQty' WHERE id = '{$row['id']}' AND session_id = '{$row['session_id']}'";
        } else if ($userId > 1) {
            $sql = "UPDATE cart SET quantity = '$newQty' WHERE id = '{$row['id']}'";
        }
    } else {
        if ($userId == 1) {
            $sql = "INSERT INTO cart (user_id, session_id, product_id, quantity) VALUES ('$userId', '$sessionId', '$productId', '$qty')";
        } else if ($userId > 1) {
            $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$userId', '$productId', '$qty')";
        }
    }
}

if ($mode === 'set') {
    if ($userId == 1) {
        $sql = "UPDATE cart SET quantity = '$qty' WHERE user_id = '$userId' AND session_id = '$sessionId' AND product_id = '$productId'";
    } else if ($userId > 1) {
        $sql = "UPDATE cart SET quantity = '$qty' WHERE user_id = '$userId' AND product_id = '$productId'";
    }
}



// result of cart add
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
    "message" => "Cart Update Successfully.",
    'run' => true
]);
exit;
