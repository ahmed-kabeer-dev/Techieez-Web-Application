<?php
// Get the product ID from the URL
if (!isset($_GET['id'])) {
    die("Product ID not provided.");
}
$productId = intval($_GET['id']);

// Connect to the database.
$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the product details.
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    die("Product not found.");
}
$product = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Details</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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

  <!-- Product Details Section -->
  <div class="small-container single-product">
    <div class="row">
      <div class="col-2">
        <!-- Display the main product image -->
        <img src="<?php echo htmlspecialchars($product['image']); ?>" width="100%" id="product-img">
        <!-- If you want thumbnails, you could add additional images here -->
      </div>
      <div class="col-2">
        <p>Home / Products</p>
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <h4>Rs.<?php echo htmlspecialchars($product['price']); ?></h4>
        <!-- Quantity field and hidden product id -->
        <input type="number" id="quantity" value="1">
        <input type="hidden" id="product-id" value="<?php echo $product['id']; ?>">
        <!-- Add to Cart button -->
        <button id="add-to-cart" class="btn">Add to Cart</button>
        <h3>Product Details</h3>
        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
      </div>
    </div>
  </div>

  <!-- Related Products Section (Optional: can remain static or be dynamic) -->
  <div class="small-container">
    <div class="row row-2">
      <h2>Related Products</h2>
      <p>View More</p>
    </div>
    <div class="row">
      <!-- For demonstration, static related products are shown.
           You may replace these with dynamic content if desired. -->
      <div class="col-4">
        <img src="Images/fp1.webp" alt="">
        <h4>Asus TUF Gaming A15 - Ryzen 7</h4>
        <p>Rs.150000</p>
      </div>
      <div class="col-4">
        <img src="Images/fp2.jpg" alt="">
        <h4>Lenovo IdeaCentre AIO 3 24IAP7 - i5</h4>
        <p>Rs.250000</p>
      </div>
      <div class="col-4">
        <img src="Images/fp3.webp" alt="">
        <h4>Asus Zenbook DUO UX8406MA - Ultra 7</h4>
        <p>Rs.350000</p>
      </div>
      <div class="col-4">
        <img src="Images/fp4.webp" alt="">
        <h4>HP Envy 14 X360 2 in 1 fc0121TU - Ultra 7</h4>
        <p>Rs.160000</p>
      </div>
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
          <img src="Images/logo.jpg" alt="">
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

  <!-- JavaScript for Product Gallery (if needed) -->
  <script>
    var ProductImg = document.getElementById("product-img");
    var SmallImg = document.getElementsByClassName("small-img");
    // If you add thumbnails, enable the following code:
    if(SmallImg.length > 0){
      SmallImg[0].onclick = function () {
          ProductImg.src = SmallImg[0].src;
      }
      if(SmallImg.length > 1){
        SmallImg[1].onclick = function () {
            ProductImg.src = SmallImg[1].src;
        }
      }
      if(SmallImg.length > 2){
        SmallImg[2].onclick = function () {
            ProductImg.src = SmallImg[2].src;
        }
      }
      if(SmallImg.length > 3){
        SmallImg[3].onclick = function () {
            ProductImg.src = SmallImg[3].src;
        }
      }
    }
  </script>

  <!-- JavaScript to Handle Add to Cart via AJAX -->
  <script>
    document.getElementById('add-to-cart').addEventListener('click', function(e) {
      e.preventDefault();  // Prevent any default action
      
      // Gather product details from the page.
      var productId = document.getElementById('product-id').value;
      var productName = "<?php echo htmlspecialchars($product['name']); ?>";
      var productPrice = <?php echo htmlspecialchars($product['price']); ?>;
      var productImage = "<?php echo htmlspecialchars($product['image']); ?>";
      var quantity = parseInt(document.getElementById('quantity').value);
      
      // Build the product object.
      var product = {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage,
        quantity: quantity
      };
      
      // Create an AJAX request to send the product data to add_to_cart.php.
      var xhr = new XMLHttpRequest();
      xhr.open("POST", "add_to_cart.php", true);
      xhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
      
      xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
          var response = JSON.parse(xhr.responseText);
          if (response.status === "success") {
            alert("Product added to cart successfully!");
          } else {
            alert("There was an error adding the product to the cart.");
          }
        }
      };
      
      xhr.send(JSON.stringify(product));
    });
  </script>
</body>
</html>
