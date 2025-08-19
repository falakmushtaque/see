<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['custom_basket'])) {
    header("Location: custom_basket.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$basket = $_SESSION['custom_basket'];

// Validate inputs
$name = trim($_POST['name']);
$address = trim($_POST['address']);
$contact = trim($_POST['contact']);
$payment_method = $_POST['payment_method'];

if (!in_array($payment_method, ['card', 'cod'])) {
    die("❌ Invalid payment method.");
}

// Get desserts info
$dessert_ids = implode(',', array_map('intval', $basket));
$query = $conn->query("SELECT * FROM desserts WHERE id IN ($dessert_ids)");

$total = 0;
$items = [];
while ($row = $query->fetch_assoc()) {
    $total += $row['price'];
    $items[] = $row;
}

// Save order to `orders` table
$order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, address, created_at) VALUES (?, ?, ?, ?, NOW())");
$order_stmt->bind_param("idss", $user_id, $total, $payment_method, $address);
$order_stmt->execute();
$order_id = $order_stmt->insert_id;

// Save each item to `order_items`
$item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");

foreach ($items as $item) {
    $quantity = 1; // Each dessert added once
    $item_stmt->bind_param("iisdi", $order_id, $item['id'], $item['name'], $item['price'], $quantity);
    $item_stmt->execute();
}

// ✅ Clear basket and redirect
unset($_SESSION['custom_basket']);
header("Location: invoice.php?id=$order_id");
exit();
