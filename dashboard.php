<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login_register.php");
    exit();
}

// Connect to the database.
$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve user details from the users table using the session username.
$username = $_SESSION["username"];
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
} else {
    header("Location: logout.php");
    exit();
}
$stmt->close();

// Retrieve purchase history for the logged-in user.
// The query now omits the non-existent status column.
$query = "SELECT 
            o.order_id, 
            o.total, 
            o.order_date, 
            GROUP_CONCAT(CONCAT(oi.product_name, ' (Qty: ', oi.quantity, ')') SEPARATOR '<br>') AS products
          FROM orders o 
          JOIN order_items oi ON o.order_id = oi.order_id 
          WHERE o.username = ? 
          GROUP BY o.order_id 
          ORDER BY o.order_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$orders = array();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Account</title>
  <link rel="stylesheet" href="style.css">
  <!-- Google Fonts & Font Awesome -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* Base Styles */
    
    /* Account Container */
    .account-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 30px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .account-container h1 {
        margin-bottom: 10px;
    }
    .account-container p {
        margin: 5px 0;
    }
    .account-container a {
        text-decoration: none;
    }
    /* Tabs Styling */
    .account-tabs {
        margin: 30px 0;
        text-align: center;
    }
    .tablink {
        padding: 10px 20px;
        cursor: pointer;
        border: none;
        background: #e0e0e0;
        margin: 0 5px;
        border-radius: 4px;
        font-size: 16px;
        transition: background 0.3s;
    }
    .tablink.active, .tablink:hover {
        background: #ccc;
    }
    .tabcontent {
        display: none;
        padding: 20px;
        border-top: 2px solid #ccc;
        margin-top: 20px;
    }
    /* Purchase History Table Styling */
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
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
      <div class="logo">
          <a href="index.html"><img src="Images/logo.png" width="125px" alt="Logo"></a>
      </div>
      <nav>
          <ul id="menuItems">
              <li><a href="index.html">Home</a></li>
              <li><a href="aboutus.html">About Us</a></li>
              <li><a href="products.php">Products</a></li>
              <li><a href="contactus.html">Contact Us</a></li>
              <li><a href="account.php">Account</a></li>
          </ul>
      </nav>
      <a href="cart.php"><img src="Images/cart.png" width="30px" height="30px" alt="Cart"></a>
      <img src="Images/menu.png" class="menu-icon" onclick="menutoggle()" alt="Menu">
  </div>
  
  <!-- Account Details -->
  <div class="account-container">
    <h1>My Account</h1>
    <p>
      Hello, <?php echo htmlspecialchars($user["username"]); ?> 
      (<a href="logout.php">Log out</a>)
    </p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
    <p>From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your account details.</p>
    
    <!-- Tabs for Account Overview and Purchase History -->
    <div class="account-tabs">
      <button class="tablink" onclick="openTab(event, 'Dashboard')" id="defaultTab">Dashboard</button>
      <button class="tablink" onclick="openTab(event, 'PurchaseHistory')">Purchase History</button>
    </div>
    
    <!-- Dashboard Tab Content -->
    <div id="Dashboard" class="tabcontent">
      <h2>Account Overview</h2>
      <p>Welcome to your account dashboard, <?php echo htmlspecialchars($user["username"]); ?>.</p>
      <!-- Additional dashboard content can be added here -->
    </div>
    
    <!-- Purchase History Tab Content -->
    <div id="PurchaseHistory" class="tabcontent">
      <h2>Purchase History</h2>
      <?php if (!empty($orders)): ?>
        <table>
          <tr>
            <th>Order ID</th>
            <th>Products</th>
            <th>Total</th>
            <th>Order Date</th>
            <th>Tracking</th>
          </tr>
          <?php foreach($orders as $order): ?>
          <tr>
            <td><?php echo htmlspecialchars($order["order_id"]); ?></td>
            <td><?php echo $order["products"]; ?></td>
            <td>Rs.<?php echo htmlspecialchars($order["total"]); ?></td>
            <td><?php echo htmlspecialchars($order["order_date"]); ?></td>
            <td><a href="order_tracking.php?order_id=<?php echo htmlspecialchars($order["order_id"]); ?>" class="btn">Track Order</a></td>
          </tr>
          <?php endforeach; ?>
        </table>
      <?php else: ?>
        <p>You have no purchase history.</p>
      <?php endif; ?>
    </div>
  </div>
  
  <!-- JavaScript for Menu Toggle and Tabs -->
  <script>
    // Menu toggle functionality
    function menutoggle() {
      var menuItems = document.getElementById("menuItems");
      if (menuItems.style.maxHeight === "0px") {
          menuItems.style.maxHeight = "200px";
      } else {
          menuItems.style.maxHeight = "0px";
      }
    }
    
    // Tab functionality
    function openTab(evt, tabName) {
      var i, tabcontent, tablinks;
      tabcontent = document.getElementsByClassName("tabcontent");
      for (i = 0; i < tabcontent.length; i++) {
          tabcontent[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("tablink");
      for (i = 0; i < tablinks.length; i++) {
          tablinks[i].className = tablinks[i].className.replace(" active", "");
      }
      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.className += " active";
    }
    
    // Set default tab on page load.
    document.getElementById("defaultTab").click();
  </script>
</body>
</html>
