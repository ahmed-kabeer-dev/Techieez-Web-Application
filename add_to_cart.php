<?php
session_start();

// Read the JSON input
$data = json_decode(file_get_contents("php://input"), true);

if($data) {
    // Retrieve product information
    $product_id    = $data['id'];
    $product_name  = $data['name'];
    $product_price = $data['price'];
    $product_image = $data['image'];
    $quantity      = (int)$data['quantity'];
    
    // Create the cart array if it doesn't exist
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }
    
    // If the product is already in the cart, update its quantity
    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            "name"     => $product_name,
            "price"    => $product_price,
            "image"    => $product_image,
            "quantity" => $quantity
        );
    }
    
    echo json_encode(array("status" => "success"));
} else {
    echo json_encode(array("status" => "error", "message" => "No data received."));
}
?>
