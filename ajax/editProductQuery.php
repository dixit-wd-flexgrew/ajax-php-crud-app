<?php
include("../helpers/validation.php");
include("../config/config.php");

$productId = $_POST["product_id"];
$pCategory = $_POST["category_id"];
$pName = $_POST["name"] ?? null;
$pDescription = $_POST["description"] ?? null;
$pPrice = $_POST["price"] ?? null;
$pStock = $_POST["stock"] ?? null;
$pImage = $_FILES["image"] ?? null;

$valid = validateProductForm($pName, $pPrice, $pCategory, $pStock, $pImage, true);

if ($valid['status'] == false) {
    echo json_encode([
        "status" => "error",
        "errors" => $valid["errors"],
    ]);
    exit;
}

if ($pImage && $pImage['error'] === 0) {

    $fileName = time() . "_" . trim(strtolower($pImage['name']));

    $uploadDir = "../uploads/products/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $imagePath = $uploadDir . $fileName;


    $sqlImage = "UPDATE products SET name= '$pName', description= '$pDescription', price= '$pPrice', category_id= '$pCategory', stock= '$pStock', image= '$imagePath' WHERE id= '$productId'";
    $resultImage = mysqli_query($conn, $sqlImage) or die("SQL Query failed");

    if ($resultImage) {
        move_uploaded_file($pImage["tmp_name"], $imagePath);
        echo json_encode([
            "status" => "success",
            "message" => "image update",
            "redirect" => "./products.php"
        ]);
        exit;
    }
} else {

    $sql = "UPDATE products SET name= '$pName', description= '$pDescription', price= '$pPrice', category_id= '$pCategory', stock= '$pStock' WHERE id= '$productId'";
    $result = mysqli_query($conn, $sql) or die("SQL Query failed");

    if ($result) {
        echo json_encode([
            "status" => "success",
            "message" => "image not update",
            "redirect" => "./products.php"
        ]);
        exit;
    }
}
