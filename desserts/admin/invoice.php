<?php
session_start();
include '../includes/db.php';

// Ensure either admin or user is logged in
if (!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get and validate order ID from query string
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($order_id <= 0) {
    die("Invalid order ID.");
}

// Prepare SQL query
if (isset($_SESSION['user_id'])) {
    // User can only view their own order
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("
        SELECT o.*, u.name AS user_name, u.email, u.address, u.contact
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ? AND o.user_id = ?
    ");
    $stmt->bind_param("ii", $order_id, $user_id);
} else {
    // Admin can view any order
    $stmt = $conn->prepare("
        SELECT o.*, u.name AS user_name, u.email, u.address, u.contact
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ?
    ");
    $stmt->bind_param("i", $order_id);
}

$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$item_stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $order['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>🧾 Invoice #<?= $order['id'] ?></h4>
        <div class="no-print d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm btn-dark">🖨️ Print</button>
            <a href="orders.php" class="btn btn-sm btn-secondary">⬅️ Back</a>
        </div>
    </div>

    <div class="mb-4">
        <strong>Customer Name:</strong> <?= htmlspecialchars($order['user_name']) ?><br>
        <strong>Email:</strong> <?= htmlspecialchars($order['email']) ?><br>
        <strong>Address:</strong> <?= htmlspecialchars($order['address']) ?><br>
        <strong>Contact:</strong> <?= htmlspecialchars($order['contact']) ?><br>
        <strong>Payment Method:</strong> <?= ucfirst(htmlspecialchars($order['payment_method'])) ?><br>
        <strong>Order Date:</strong> <?= date('d-M-Y h:i A', strtotime($order['created_at'])) ?><br>
    </div>

    <table class="table table-bordered bg-white shadow">
        <thead class="table-dark">
            <tr>
                <th>Dessert</th>
                <th>Price (Rs.)</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            <?php while ($item = $items->fetch_assoc()): ?>
                <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                </tr>
            <?php endwhile; ?>
            <tr class="fw-bold">
                <td colspan="3" class="text-end">Total</td>
                <td>Rs. <?= number_format($total, 2) ?></td>
            </tr>
        </tbody>
    </table>
</div>
</body>
</html>
