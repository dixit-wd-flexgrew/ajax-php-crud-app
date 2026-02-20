<?php
include("../helpers/validation.php");
include("../config/config.php");

$pCategory = $_POST["category_id"];
$pName = $_POST["name"] ?? null;
$pDescription = $_POST["description"] ?? null;
$pPrice = $_POST["price"] ?? null;
$pStock = $_POST["stock"] ?? null;
$pImage = $_FILES["image"] ?? null;


$valid = validateProductForm($pName, $pPrice, $pCategory, $pStock, $pImage);

if ($valid['status'] == false) {
    echo json_encode([
        "status" => "error",
        "errors" => $valid["errors"],
    ]);
    exit;
}

$checkSql = "SELECT id FROM products WHERE name = '$pName' LIMIT 1";
$checkRes = mysqli_query($conn, $checkSql) or die("SQL Query failed");

if(mysqli_num_rows($checkRes) > 0) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "message" => "Product is already present in database"
        ]
    ]);
    exit;
}

$fileName = time() . "_" . trim(strtolower($pImage['name']));

$uploadDir = "../uploads/products/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$imagePath = $uploadDir . $fileName;


$insertSql = "INSERT INTO products (category_id, name, description, price, stock, image) VALUES ('$pCategory', '$pName', '$pDescription', '$pPrice', '$pStock', '$imagePath')";
$result = mysqli_query($conn, $insertSql) or die("SQL Query failed");
    
if($result) {
    move_uploaded_file($pImage["tmp_name"], $imagePath);
    echo json_encode([
        "status"=> "success",
        "message" => "Product added Successfully"
    ]);
    exit;
} else {
    echo json_encode([
        "status"=> "error",
        "message" => "Insert failed"
    ]);
    exit;
}
