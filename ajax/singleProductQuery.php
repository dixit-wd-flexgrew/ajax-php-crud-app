<?php

require("../config/config.php");

session_start();

$pId = $_GET["pid"];

$sql = "SELECT p.id, p.name, p.category_id, c.category_name, p.description, p.price, p.stock, p.image FROM products p INNER JOIN categories c ON p.category_id = c.id WHERE p.status = 1 AND p.id = $pId";
$result = mysqli_query($conn, $sql);

$output = "";
if (mysqli_num_rows($result) > 0) {
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    foreach ($rows as $row) {
        $img = substr($row['image'], 1);
        $output .= "<div class='product-col col-lg-4 pb-2'>
                        <div class='card product-card d-flex flex-column' data-product-id='{$row['id']}'>
                        <div class='product-img-cont d-flex justify-content-center align-items-center'>
                        <img src='{$img}' class='card-img-top product-img' alt='{$row['name']}'>
                        </div>
                            <div class='card-body'>
                                <h5 class='card-title product-title'>{$row['name']}</h5>
                                <p class='card-text'>{$row['description']}</p>
                                <div class='d-flex justify-content-between align-items-center mb-2'>
                                    <p id='{$row['category_id']}' class='category mb-0'>{$row['category_name']}</p>
                                    <p class='stock mb-0'>{$row['stock']}</p>
                                </div>
                               <h4 class='price mb-0'>$" . $row['price'] . "</h4>
                                <div class='d-flex justify-content-between mt-2'>
                                <a href='#' id='add-to-cart' class='btn btn-primary'>Add to cart</a>";
        if (isset($_SESSION["user_type"]) == "admin") {
            $output .=  "<a href='' id='edit-product' class='btn btn-success'>edit</a>";
        }

        $output .=              "</div>
                            </div>
                        </div>
                    </div>";
    }
} else {
    $output .= "There is no Products found!!!";
}

echo $output;
