<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require "config.php";

// Check if it's a specific category request or all categories

    // Get all active categories
    $result = mysqli_query($conn, "SELECT * FROM product WHERE status = '1' ORDER BY id DESC");
    $products = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    echo json_encode($products);

?>