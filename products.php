<?php
// Connect to the database and fetch products
$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, price, image FROM products ORDER BY id DESC";
$result = $conn->query($sql);
$products = array();
if ($result && $result->num_rows > 0) {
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- No extra inline CSS is added so that external CSS controls styling -->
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
              <li><a href="account.php">My Account</a></li>
              <li><a href="admin_login.php">Admin Login</a></li>
          </ul>
      </nav>
      <a href="cart.php"><img src="Images/cart.png" width="30px" height="30px" alt="Cart"></a>
      <img src="Images/menu.png" class="menu-icon" onclick="menutoggle()" alt="Menu">
  </div>
  
  <!-- Search Bar -->
  <div class="search-container">
      <form action="search.php" method="get" class="search-bar">
          <input type="text" placeholder="Search products..." name="query">
          <button type="submit"><i class="fas fa-search"></i></button>
      </form>
  </div>
  
  <!-- Products Section -->
  <div class="small-container">
      <div class="row row-2">
          <h2>All Products</h2>
          <select>
              <option>Default Sorting</option>
              <option>Sort by price</option>
              <option>Sort by popularity</option>
              <option>Sort by rating</option>
              <option>Sort by sale</option>
          </select>
      </div>
      <div class="row">
          <?php if(count($products) > 0): ?>
              <?php foreach($products as $product): ?>
                  <div class="col-4">
                      <a href="productdetails.php?id=<?php echo $product['id']; ?>">
                          <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                          <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                          <p>Rs.<?php echo htmlspecialchars($product['price']); ?></p>
                      </a>
                  </div>
              <?php endforeach; ?>
          <?php else: ?>
              <p>No products found.</p>
          <?php endif; ?>
      </div>
      <div class="page-btn">
          <span>1</span>
          <span>2</span>
          <span>3</span>
          <span>4</span>
          <span>&#10140;</span>
      </div>
  </div>
  
  <!-- Footer -->
  <div class="footer">
      <div class="container">
          <div class="row">
              <div class="footer-col-1">
                  <h3>Download Our App</h3>
                  <p>Download App for Android and ios mobile phone.</p>
                  <div class="app-logo">
                      <img src="Images/googleplay.png">
                      <img src="Images/appstore.png">
                  </div>
              </div>
              <div class="footer-col-2">
                  <img src="Images/logof.png" alt="">
                  <p>Eez your shopping with techieez</p>
              </div>
              <div class="footer-col-3">
                  <h3>Useful Links</h3>
                  <ul>
                      <li>Coupons</li>
                      <li>Blog Post</li>
                      <li>Return Policy</li>
                      <li>Join Affiliate</li>
                  </ul>
              </div>
              <div class="footer-col-4">
                  <h3>Follow Us</h3>
                  <ul>
                      <li>Facebook</li>
                      <li>Twitter</li>
                      <li>Instagram</li>
                      <li>Youtube</li>
                  </ul>
              </div>
          </div>
          <hr>
          <p class="copyright">Copyright 2024 - Techieez. All rights reserved</p>
      </div>
  </div>
  
  <!-- JavaScript for Toggle Menu -->
  <script>
    var menuItems = document.getElementById("menuItems");
    menuItems.style.maxHeight = "0px";
    function menutoggle() {
      if (menuItems.style.maxHeight == "0px") {
        menuItems.style.maxHeight = "200px";
      } else {
        menuItems.style.maxHeight = "0px";
      }
    }
  </script>
</body>
</html>
