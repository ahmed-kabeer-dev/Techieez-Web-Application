<?php
session_start();

// Get the JSON data from the request
$data = json_decode(file_get_contents("php://input"), true);

if ($data && isset($data['id'])) {
    $product_id = $data['id'];
    
    // Remove the product if it exists in the session cart
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        echo json_encode(["status" => "success"]);
        exit;
    }
}

echo json_encode(["status" => "error", "message" => "Product not found or no data received"]);
?>
