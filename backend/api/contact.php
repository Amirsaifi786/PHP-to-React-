<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  echo json_encode([
    "status" => true,
    "message" => "Message sent successfully"
  ]);
}
