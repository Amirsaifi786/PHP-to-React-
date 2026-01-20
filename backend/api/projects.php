<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require "config.php";

// Check if it's a specific category request or all categories
if (isset($_GET['id'])) {
    // Get single category by ID
    $category_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $result = mysqli_query($conn, 
        "SELECT * FROM category WHERE id = '$category_id' AND status = '1'"
    );
    
    if (mysqli_num_rows($result) > 0) {
        $category = mysqli_fetch_assoc($result);
        echo json_encode($category);
    } else {
        echo json_encode(['error' => 'Category not found']);
    }
} else {
    // Get all active categories
    $result = mysqli_query($conn, "SELECT * FROM category WHERE status = '1' ORDER BY id DESC");
    $data = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    
    echo json_encode($data);
}
?>