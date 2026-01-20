<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require "config.php";

// Get category ID from request
$category_id = isset($_GET['category_id']) ? mysqli_real_escape_string($conn, $_GET['category_id']) : null;

if ($category_id) {
    // First get category details
    $category_query = mysqli_query($conn, 
        "SELECT * FROM category WHERE id = '$category_id' AND status = '1'"
    );
    
    $category = mysqli_fetch_assoc($category_query);
    
    // Then get all projects under this category
    $projects_query = mysqli_query($conn, 
        "SELECT * FROM product WHERE category = '$category_id' AND status = '1' ORDER BY id DESC"
    );
    
    $projects = [];
    while ($row = mysqli_fetch_assoc($projects_query)) {
        $projects[] = $row;
    }
    
    // Send response
    echo json_encode([
        'success' => true,
        'category' => $category,
        'projects' => $projects
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Category ID is required'
    ]);
}
?>