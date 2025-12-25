<?php
session_start();
if (!isset($_SESSION["admin"]) || $_SESSION["admin"] !== true) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET["id"])) {
    die("Product ID not provided.");
}
$productId = intval($_GET["id"]);
$message = "";
$clearFields = false;

$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $price = floatval($_POST["price"]);
    $image = trim($_POST["image"]);
    $description = trim($_POST["description"]);

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ?, description = ? WHERE id = ?");
    $stmt->bind_param("sdssi", $name, $price, $image, $description, $productId);
    if ($stmt->execute()) {
        $message = "Product updated successfully.";
        $clearFields = true;  // Set flag to clear fields
    } else {
        $message = "Error updating product: " . $stmt->error;
    }
    $stmt->close();
}

if (!$clearFields) {
    // If not clearing, load the product details from the database
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows != 1) {
        die("Product not found.");
    }
    $product = $result->fetch_assoc();
    $stmt->close();
} else {
    // Clear product details so that the form fields are empty
    $product = array(
        "name" => "",
        "price" => "",
        "image" => "",
        "description" => ""
    );
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Product</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    .form-container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .form-container h2 {
      text-align: center;
    }
    .form-container input, .form-container textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .form-container button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .form-container button:hover {
      background: #0056b3;
    }
    .message {
      text-align: center;
      color: green;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Update Product</h2>
    <?php if ($message != "") { echo "<p class='message'>$message</p>"; } ?>
    <form method="POST" action="">
      <input type="text" id="name" name="name" placeholder="Product Name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
      <input type="number" step="0.01" id="price" name="price" placeholder="Price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
      <input type="text" id="image" name="image" placeholder="Image URL" value="<?php echo htmlspecialchars($product['image']); ?>" required>
      <textarea id="description" name="description" placeholder="Product Details" required><?php echo htmlspecialchars($product['description']); ?></textarea>
      <button type="submit">Update Product</button>
    </form>
  </div>
</body>
</html>
