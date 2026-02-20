<?php 

require("../config/config.php");

$sql = "SELECT id, category_name FROM categories ORDER BY category_name ASC";
$result = mysqli_query($conn, $sql) or die("SQL Query Failed.");

$output = "";
if (mysqli_num_rows($result) > 0) {
   $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    foreach($rows as $data) {
        $output .= "<option value='{$data['id']}'>{$data['category_name']}</option>";
    }
    echo $output;

} else {
    echo $output = "There is no category found!!!";
}



?>