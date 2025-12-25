<?php
session_start();
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
  <!-- Include your fonts and CSS as needed -->
</head>
<body>
  <div class="navbar">
    <!-- Your navbar code here -->
  </div>
  
  <div class="checkout-container" style="max-width:800px; margin: 0 auto; padding: 20px;">
    <h2>Checkout</h2>
    <h3>Your Order</h3>
    <table border="1" width="100%" cellspacing="0" cellpadding="10">
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>SubTotal</th>
      </tr>
      <?php foreach($cart_items as $id => $item): 
          $subtotal = $item['price'] * $item['quantity'];
          $total += $subtotal;
      ?>
      <tr>
        <td><?php echo $item['name']; ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td>Rs.<?php echo $subtotal; ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="2"><strong>Total</strong></td>
        <td><strong>Rs.<?php echo $total; ?></strong></td>
      </tr>
    </table>
    
    <!-- Place Order Form -->
    <form action="place_order.php" method="post" style="margin-top: 20px; text-align: center;">
      <!-- You can add additional fields here if needed (like shipping address, customer info, etc.) -->
      <button type="submit" class="btn">Place Order</button>
    </form>
  </div>
</body>
</html>
