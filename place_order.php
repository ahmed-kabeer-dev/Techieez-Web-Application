<?php 
session_start();
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty. Please add items to your cart.";
    exit;
}

$total = 0;
$cart_items = $_SESSION['cart'];
foreach($cart_items as $item){
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
}

// Database connection settings
$host = "localhost";
$user = "root";
$password = "";   
$dbname = "techieez_db";

// Create connection using MySQLi
$conn = new mysqli($host, $user, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the user is logged in so we can attach the order to a user.
if (!isset($_SESSION["username"])) {
    echo "You must be logged in to place an order.";
    exit;
}
$username = $_SESSION["username"];

// Insert the order into the orders table (now including the username)
$stmt = $conn->prepare("INSERT INTO orders (total, username) VALUES (?, ?)");
$stmt->bind_param("ds", $total, $username);
if($stmt->execute()){
    $order_id = $stmt->insert_id;
} else {
    die("Error inserting order: " . $stmt->error);
}
$stmt->close();

// Insert each order item into the order_items table
$stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
foreach($cart_items as $id => $item){
    $product_id   = $id; // Or use a dedicated product ID if available.
    $product_name = $item['name'];
    $quantity     = $item['quantity'];
    $price        = $item['price'];
    $subtotal     = $price * $quantity;
    $stmt->bind_param("iisidd", $order_id, $product_id, $product_name, $quantity, $price, $subtotal);
    $stmt->execute();
}
$stmt->close();

$conn->close();

// Clear the cart
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="order-confirmation" style="text-align: center; padding: 50px;">
    <h2>Thank You for Your Order!</h2>
    <p>Your order has been placed successfully.</p>
    <p>Order ID: <?php echo $order_id; ?></p>
    <p>Total: Rs.<?php echo $total; ?></p>
    <a href="dashboard.php" class="btn">View Purchase History</a>
  </div>
</body>
</html>
