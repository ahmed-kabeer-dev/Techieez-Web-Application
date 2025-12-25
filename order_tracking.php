<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login_register.php");
    exit();
}

if (!isset($_GET["order_id"])) {
    die("Order ID not provided.");
}

$orderId = intval($_GET["order_id"]);

$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the order details along with products.
$query = "SELECT 
            o.order_id, 
            o.order_date, 
            o.total, 
            o.status,
            GROUP_CONCAT(CONCAT(oi.product_name, ' (Qty: ', oi.quantity, ')') SEPARATOR '<br>') AS products
          FROM orders o 
          JOIN order_items oi ON o.order_id = oi.order_id 
          WHERE o.order_id = ? AND o.username = ?
          GROUP BY o.order_id";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $orderId, $_SESSION["username"]);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) {
    die("Order not found or you do not have permission to view this order.");
}
$order = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Tracking</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    .tracking-container {
      max-width: 600px;
      margin: 50px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .tracking-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .tracking-container p {
      margin: 10px 0;
    }
    .btn {
      padding: 8px 16px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
    }
    .btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="tracking-container">
    <h2>Order Details</h2>
    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order["order_id"]); ?></p>
    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order["order_date"]); ?></p>
    <p><strong>Total:</strong> Rs.<?php echo htmlspecialchars($order["total"]); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($order["status"]); ?></p>
    <p><strong>Products:</strong><br><?php echo $order["products"]; ?></p>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
  </div>
</body>
</html>
