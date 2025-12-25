<?php
session_start();
if (!isset($_SESSION["admin"]) || $_SESSION["admin"] !== true) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET["order_id"])) {
    die("Order ID not provided.");
}

$orderId = intval($_GET["order_id"]);
$statusOptions = ["Pending", "Processing", "Shipped", "Delivered", "Cancelled"];

$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newStatus = $_POST["status"];
    if (!in_array($newStatus, $statusOptions)) {
        die("Invalid status value.");
    }
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $newStatus, $orderId);
    if ($stmt->execute()) {
        header("Location: admin_panel.php");
        exit();
    } else {
        echo "Error updating order status: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT status FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows != 1) {
    die("Order not found.");
}
$order = $result->fetch_assoc();
$currentStatus = $order["status"];
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Order Status</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    .update-container {
      max-width: 400px;
      margin: 50px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .update-container h2 {
      text-align: center;
    }
    .update-container select,
    .update-container button {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
    }
    .update-container button {
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .update-container button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="update-container">
    <h2>Update Order Status</h2>
    <form method="POST" action="">
      <label for="status">Status:</label>
      <select name="status" id="status" required>
        <?php foreach ($statusOptions as $option): ?>
          <option value="<?php echo $option; ?>" <?php if ($option == $currentStatus) echo "selected"; ?>>
            <?php echo $option; ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Update Status</button>
    </form>
  </div>
</body>
</html>
