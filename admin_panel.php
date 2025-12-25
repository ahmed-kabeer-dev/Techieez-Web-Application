<?php
session_start();
if (!isset($_SESSION["admin"]) || $_SESSION["admin"] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Connect to the database.
$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve customers from the users table.
$users = array();
$result = $conn->query("SELECT id, username, email FROM users");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

// Retrieve orders from the orders table.
$orders = array();
$result = $conn->query("SELECT order_id, order_date, total, username, status FROM orders ORDER BY order_date DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Retrieve products from the products table.
$products = array();
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 0;
    }
    .navbar {
      padding: 10px 20px;
      position: relative;
    }
    .navbar h1 {
      margin: 0;
    }
    .logout {
      position: absolute;
      right: 20px;
      top: 15px;
      color: #fff;
      text-decoration: none;
    }
    .container {
      max-width: 1200px;
      margin: 40px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .tab-button {
      padding: 10px 20px;
      margin: 0 5px;
      border: none;
      background: #e0e0e0;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }
    .tab-button.active {
      background: #ccc;
    }
    .tab-content {
      display: none;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th, td {
      padding: 12px;
      text-align: center;
    }
    
    .btn {
      padding: 5px 10px;
      text-decoration: none;
      border-radius: 4px;
      margin: 2px;
    }
    
    .add-btn {
      display: inline-block;
      margin: 10px 0;
      padding: 8px 12px;
      background: #28a745;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
    }
    .add-btn:hover {
      background: #218838;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <h1>Admin Panel</h1>
    <a href="admin_logout.php" class="logout">Logout</a>
  </div>
  <div class="container">
    <div class="tabs">
      <button class="tab-button active" onclick="openTab(event, 'users')">User Management</button>
      <button class="tab-button" onclick="openTab(event, 'orders')">Order Management</button>
      <button class="tab-button" onclick="openTab(event, 'products')">Product Management</button>
    </div>
    <!-- User Management Tab -->
    <div id="users" class="tab-content" style="display: block;">
      <h2>User Management - Customers</h2>
      <?php if (count($users) > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
        <?php foreach($users as $user): ?>
        <tr>
          <td><?php echo htmlspecialchars($user['id']); ?></td>
          <td><?php echo htmlspecialchars($user['username']); ?></td>
          <td><?php echo htmlspecialchars($user['email']); ?></td>
          <td>
            <a href="delete_user.php?id=<?php echo htmlspecialchars($user['id']); ?>" class="btn" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p>No users found.</p>
      <?php endif; ?>
    </div>
    <!-- Order Management Tab -->
    <div id="orders" class="tab-content">
      <h2>Order Management</h2>
      <?php if (count($orders) > 0): ?>
      <table>
        <tr>
          <th>Order ID</th>
          <th>Username</th>
          <th>Order Date</th>
          <th>Total</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
        <?php foreach($orders as $order): ?>
        <tr>
          <td><?php echo htmlspecialchars($order['order_id']); ?></td>
          <td><?php echo htmlspecialchars($order['username']); ?></td>
          <td><?php echo htmlspecialchars($order['order_date']); ?></td>
          <td>Rs.<?php echo htmlspecialchars($order['total']); ?></td>
          <td><?php echo htmlspecialchars($order['status']); ?></td>
          <td>
            <a href="order_update.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>" class="btn">Update Status</a>
            <a href="delete_order.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>" class="btn" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p>No orders found.</p>
      <?php endif; ?>
    </div>
    <!-- Product Management Tab -->
    <div id="products" class="tab-content">
      <h2>Product Management</h2>
      <a href="add_product.php" class="add-btn">Add New Product</a>
      <?php if (count($products) > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
        <?php foreach($products as $product): ?>
        <tr>
          <td><?php echo htmlspecialchars($product['id']); ?></td>
          <td><?php echo htmlspecialchars($product['name']); ?></td>
          <td>Rs.<?php echo htmlspecialchars($product['price']); ?></td>
          <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="" width="60"></td>
          <td>
            <a href="update_product.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn">Update</a>
            <a href="delete_product.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p>No products found.</p>
      <?php endif; ?>
    </div>
  </div>
  <script>
    function openTab(evt, tabName) {
      var i, tabcontent, tabbuttons;
      tabcontent = document.getElementsByClassName("tab-content");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
      }
      tabbuttons = document.getElementsByClassName("tab-button");
      for (i = 0; i < tabbuttons.length; i++) {
        tabbuttons[i].classList.remove("active");
      }
      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.classList.add("active");
    }
  </script>
</body>
</html>
