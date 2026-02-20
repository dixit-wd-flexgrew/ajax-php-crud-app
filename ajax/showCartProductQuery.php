<?php
require("../config/config.php");

session_start();

$userId = $_SESSION['user_id'] ?? 1;
$sessionId = session_id();

if ($userId == 1) {
    $sql = "SELECT crt.id AS cart_id, crt.quantity AS qty, p.id AS product_id, p.name, p.price, p.stock, p.image, c.id AS category_id, c.category_name FROM cart AS crt INNER JOIN products AS p ON crt.product_id = p.id INNER JOIN categories AS c ON p.category_id = c.id WHERE crt.user_id = '$userId' AND crt.session_id = '$sessionId' ORDER BY crt.created_at DESC";
} else if ($userId > 1) {
    $sql = "SELECT crt.id AS cart_id, crt.quantity AS qty, p.id AS product_id, p.name, p.price, p.stock, p.image, c.id AS category_id, c.category_name FROM cart AS crt INNER JOIN products AS p ON crt.product_id = p.id INNER JOIN categories AS c ON p.category_id = c.id WHERE crt.user_id = '$userId' ORDER BY crt.created_at DESC";
}
$result = mysqli_query($conn, $sql) or die("SQL Query failed");

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "not getting any carts."
    ]);
}

$output = "";
$output2 = "";
if (mysqli_num_rows($result) > 0) {
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    foreach ($rows as $row) {
        $img = substr($row['image'], 1);
        $output .= "<div class='cart-col col-lg-7 pb-2'>
                        <div class='card position-relative cart-card d-flex flex-row' data-cart-id='{$row['cart_id']}' data-product-id='{$row['product_id']}'>
                            <button type='button' class='clear-cart btn btn-danger btn-sm rounded-circle remove-item'>
                                &times;
                            </button>
                            <div class='cart-img-cont d-flex justify-content-center align-items-center'>
                                <img src='{$img}' class='card-img-top cart-img' alt='{$row['name']}'>
                            </div>
                            <div class='card-body d-flex flex-column'>
                                <h5 class='card-title cart-title'>{$row['name']}</h5>
                                <div class='d-flex justify-content-between align-items-center'>
                                    <p id='{$row['category_id']}' class='category mb-0'>{$row['category_name']}</p>
                                    <p class='quantity mb-0'>Quantity: <span>{$row['qty']}</span></p>
                                    <p class='stock mb-0'>{$row['stock']}</p>
                                </div>
                                <h3 class='price mb-0'>$" . $row['price'] * $row['qty'] . "</h3>
                                <div class='set-quantity-cont d-flex align-items-center gap-2 mt-3'>
                                <div class='set-mp-cont d-flex align-items-center gap-3'>
                                    <button type='button' id='cart-minus' class='btn btn-primary cart-minus'>-</button>
                                    <span class='set-quantity'>{$row['qty']}</span>
                                    <button type='button' id='cart-plus' class='btn btn-primary cart-plus'>+</button>
                                </div>
                                <!-- <button type='submit' id='cart-qty-submit' class='btn btn-success'>Submit</button> -->
                                </div>
                            </div>
                        </div>
                    </div>";
    }
} else {
    $output2 .= "<div class='empty-cart-box'>
                        <div class='empty-cart-icon'>🛒</div>
                        <h3>Your cart is empty</h3>
                        <p>Looks like you haven’t added anything to your cart yet.</p>
                        <a href='./products.php' class='btn-shop'>Continue Shopping</a>
                    </div>";
}

if (mysqli_num_rows($result) > 0) {
    echo json_encode([
        "status" => "success",
        "cart" => true,
        "res" => $output
    ]);
}
if (mysqli_num_rows($result) === 0) {
    echo json_encode([
        "status" => "success",
        "cart" => false,
        "res2" => $output2
    ]);
}
