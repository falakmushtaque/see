<?php
session_start();
if (!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// ✅ Fixed this line
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    die("Invalid Order ID.");
}

// Fetch order and user info
$stmt = $conn->prepare("
    SELECT o.*, u.name AS user_name, u.email 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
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
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3>🧾 Order Details (#<?= $order['id'] ?>)</h3>
        <a href="orders.php" class="btn btn-dark">⬅️ Back to Orders</a>
    </div>

    <div class="card mb-4 p-4 shadow-sm">
        <h5 class="mb-3">📌 Customer Info</h5>
        <p><strong>Name:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
        <p><strong>Payment Method:</strong> <?= ucfirst($order['payment_method']) ?></p>
        <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
        <p><strong>Order Date:</strong> <?= date("d-M-Y h:i A", strtotime($order['created_at'])) ?></p>
    </div>

    <div class="card p-4 shadow-sm">
        <h5 class="mb-3">🍰 Ordered Desserts</h5>
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-secondary">
                <tr>
                    <th>Image</th>
                    <th>Dessert</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php while ($item = $items->fetch_assoc()): ?>
                    <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($item['image']) ?>" width="70" style="border-radius:5px;">
                        </td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td>Rs. <?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Rs. <?= number_format($subtotal, 2) ?></td>
                    </tr>
                <?php endwhile; ?>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total</td>
                    <td>Rs. <?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
