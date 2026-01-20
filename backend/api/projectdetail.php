<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require "config.php";

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'Product ID is required'
    ]);
    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM product WHERE id = '$id' AND status = '1' LIMIT 1"
);

$product = mysqli_fetch_assoc($query);

if (!$product) {
    echo json_encode([
        'success' => false,
        'message' => 'Product not found'
    ]);
    exit;
}

/* ===== CREATE GALLERY FROM SAME TABLE ===== */
$images = [];

// main image
if (!empty($product['image'])) {
    $images[] = ['image' => $product['image']];
}

// optional extra image
if (!empty($product['image_new'])) {
    $images[] = ['image' => $product['image_new']];
}

echo json_encode([
    'success' => true,
    'product' => $product,
    'images' => $images
]);
