<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

$name = htmlspecialchars(trim($_POST['name']));
$address = htmlspecialchars(trim($_POST['address']));
$contact = htmlspecialchars(trim($_POST['contact']));
$payment_method = $_POST['payment_method'];
$total = 0;

// ✅ Validate payment method correctly
$allowed_methods = ['debit', 'credit', 'cod'];
if (!in_array($payment_method, $allowed_methods)) {
    die("❌ Invalid payment method selected.");
}

foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// ✅ Insert into orders
$stmt = $conn->prepare("INSERT INTO orders (user_id, name, address, contact, payment_method, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssd", $user_id, $name, $address, $contact, $payment_method, $total);
if (!$stmt->execute()) {
    die("❌ Failed to place order. Error: " . $stmt->error);
}
$order_id = $stmt->insert_id;
$stmt->close();

// ✅ Insert order items
foreach ($cart as $product_id => $item) {
    $product_name = $item['name'];
    $price = $item['price'];
    $quantity = $item['quantity'];
    $subtotal = $price * $quantity;

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisddi", $order_id, $product_id, $product_name, $price, $quantity, $subtotal);
    $stmt->execute();
    $stmt->close();
}

// ✅ Clear cart
$_SESSION['cart'] = [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success bg-opacity-10">
<div class="container py-5">
    <div class="col-md-8 offset-md-2 text-center bg-white p-5 shadow rounded">
        <h2 class="text-success mb-3">🎉 Order Placed Successfully!</h2>
        <p>Thank you <strong><?= htmlspecialchars($name) ?></strong> for your order.</p>
        <p>Total Amount: <strong>Rs. <?= number_format($total, 2) ?></strong></p>
        <p>Payment Method: <strong><?= ucfirst($payment_method) ?></strong></p>
        <a href="dashboard.php" class="btn btn-primary mt-4">🏠 Return to Dashboard</a>
    </div>
</div>
</body>
</html>
