<?php
session_start();
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
?>
<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <div class="navbar">
      <div class="logo">
          <a href="index.html"><img src="Images/logo.png" width="125px"></a>
      </div>
      <nav>
          <ul id="menuItems">
              <li><a href="index.html">Home</a></li>
              <li><a href="aboutus.html">About Us</a></li>
              <li><a href="products.html">Products</a></li>
              <li><a href="contactus.html">Contact Us</a></li>
              <li><a href="account.php">Account</a></li>
              <li><a href="admin_login.php">Admin Login</a></li>
          </ul>
      </nav>
      <a href="cart.php"><img src="Images/cart.png" width="30px" height="30px"></a>
      <img src="Images/menu.png" class="menu-icon" onclick="menutoggle()">
  </div>

  <!-----------Cart Items Details--------->  
  <div class="small-container cart-page">
    <table>
      <tr>
          <th>Product</th>
          <th>Quantity</th>
          <th>SubTotal</th>
      </tr>
      <?php foreach($cart_items as $id => $item): 
          $subtotal = $item['price'] * $item['quantity'];
          $total += $subtotal;
      ?>
      <!-- Each row is given an ID "row-<product id>" for easy removal -->
      <tr id="row-<?php echo $id; ?>">
          <td>
              <div class="cart-info">
                  <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                  <div>
                      <p><?php echo $item['name']; ?></p>
                      <small>Price: Rs.<?php echo $item['price']; ?></small>
                      <br>
                      <!-- Delete button includes a data attribute with the product ID -->
                      <button class="delete-btn" data-id="<?php echo $id; ?>"><i class="fas fa-trash"></i></button>
                  </div>
              </div>
          </td>
          <td>
              <input type="number" value="<?php echo $item['quantity']; ?>" data-id="<?php echo $id; ?>" class="update-quantity">
          </td>
          <td>Rs.<?php echo $subtotal; ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <div class="total-price">
  <table>
      <tr>
          <td>Total</td>
          <td id="total-amount">Rs.<?php echo $total; ?></td>
      </tr>
  </table>
</div>

<!-- Proceed to Checkout Button -->
<div class="checkout-button" style="text-align: center; margin: 20px 0;">
  <a href="checkout.php" class="btn">Proceed to checkout</a>
</div>
  </div>

  <!-----------Footer--------->  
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

  <!-----------JS for Toggle Menu--------->  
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

  <!-----------JS for Deleting a Product from Cart via AJAX--------->  
  <script>
    // Attach an event listener to all delete buttons
    document.querySelectorAll('.delete-btn').forEach(function(button) {
      button.addEventListener('click', function() {
        // Retrieve the product id from the data attribute
        var productId = this.getAttribute('data-id');

        // Create an AJAX request to delete the product from the session cart
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'delete_from_cart.php', true);
        xhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");

        xhr.onreadystatechange = function() {
          if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            if(response.status === 'success'){
              // Locate the row that is about to be deleted
              var row = document.getElementById("row-" + productId);
              if(row) {
                // Retrieve the row's subtotal before removing it.
                // We assume the last <td> in the row contains the subtotal.
                var subtotalText = row.querySelector('td:last-child').innerText;
                var rowSubtotal = parseFloat(subtotalText.replace("Rs.", "").trim());

                // Get the total element
                var totalElem = document.getElementById('total-amount');
                var currentTotal = parseFloat(totalElem.innerText.replace("Rs.", "").trim());
                
                // Calculate the new total and update the DOM
                var newTotal = currentTotal - rowSubtotal;
                totalElem.innerText = "Rs." + newTotal;

                // Finally, remove the product row from the table
                row.parentNode.removeChild(row);
              }
            } else {
              alert("Error deleting product from cart.");
            }
          }
        };

        // Send the product ID in JSON format
        xhr.send(JSON.stringify({ id: productId }));
      });
    });
  </script>
</body>
</html>
