<?php
// CORS + JSON headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// DB connection
require_once "../config.php";

// Query (services / home section)
$sql = "SELECT 
          id,
          category,
          subcategory,
          subcategory2,
          name,
          image,
          description,
          status,
          date
        FROM service
        WHERE status = '1'";

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
  }
}

// JSON response
echo json_encode($data);
