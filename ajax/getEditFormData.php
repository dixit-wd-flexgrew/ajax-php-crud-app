<?php 
require("../config/config.php");

$pId = $_GET["pid"];


$sql = "SELECT p.id, p.name, p.category_id, c.category_name, p.description, p.price, p.stock, p.image FROM products p INNER JOIN categories c ON p.category_id = c.id WHERE p.status = 1 AND p.id = $pId";
$result = mysqli_query($conn, $sql);

$row = "";
if(mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        "status" => "success",
        "res" => $row
    ]);
} else {
    echo json_encode([
        "status"=> "error"
    ]);
}

?>