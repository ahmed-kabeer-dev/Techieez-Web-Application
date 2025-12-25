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

$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: admin_panel.php");
exit();
?>
