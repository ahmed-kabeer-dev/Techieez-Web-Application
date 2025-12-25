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

$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: admin_panel.php");
exit();
?>
