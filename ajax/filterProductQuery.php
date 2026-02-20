<?php 

// include("../helpers/validation.php");
require("../config/config.php");

session_start();

$limit = 10;
$page = "";
if(isset($_GET["page_no"])) {
   $page = $_GET["page_no"];
} else {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$filterValue = isset($_GET["filter"]) ? $_GET["filter"] : die("filter not valid");

// $valid = validateSearch($filterValue);

// if ($valid['status'] == false) {
//     echo json_encode([
//         "status" => "error",
//         "message" => $valid["errors"],
//     ]);
//     exit;
// }

$sql = "SELECT p.id, p.name, p.category_id, c.category_name, p.description, p.price, p.stock, p.image FROM products p INNER JOIN categories c ON p.category_id = c.id WHERE p.category_id = {$filterValue} AND p.status = 1 ORDER BY p.name LIMIT {$offset}, {$limit}";

$result = mysqli_query($conn, $sql) or die("SQL Query failed");

$output = "";
$rows = "";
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
    $recordSql = "SELECT * FROM products p WHERE p.category_id = {$filterValue} AND p.status = 1";
    $recordResult = mysqli_query($conn, $recordSql) or die("SQL Query failed");
    $totalRecord = mysqli_num_rows($recordResult);
    $totalPages = ceil($totalRecord / $limit);

    $output .= "<nav class='pagination-cont d-flex justify-content-center mt-3' aria-label=''>
                    <ul class='pagination'>";
    for($i = 1; $i <= $totalPages; $i++) {
        if($i == $page) {
            $className = "active";
        } else {
            $className = "";
        }
    $output .= "<li class='page-item'>
                    <a class='page-link {$className}' id='{$i}' href='' aria-current='page'>{$i}</a>
                </li>";
    }
    $output .= "    </ul>
                </nav>"; 
} else {
    $output = "There is no Products found!!!";
}

if(mysqli_num_rows($result) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => $output
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "res" => $output,
    "filteredArr" => $rows,
]);
exit;


?>