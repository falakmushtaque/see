<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🍰 My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffe4ec, #fff7f0);
            font-family: 'Segoe UI', sans-serif;
        }
        .order-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            padding: 25px;
            margin-bottom: 30px;
            transition: 0.3s ease;
        }
        .order-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.12);
        }
        .order-status {
            font-weight: bold;
            font-size: 0.95rem;
        }
        .btn-invoice {
            background-color: #d62828;
            color: white;
        }
        .btn-invoice:hover {
            background-color: #b71c1c;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-4">🛍️ Your Orders</h2>

    <?php if ($orders->num_rows > 0): ?>
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="order-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-2">Order #<?= $order['id'] ?></h5>
                        <p class="mb-1"><strong>Date:</strong> <?= date('d M Y h:i A', strtotime($order['created_at'])) ?></p>
                        <p class="mb-1"><strong>Total:</strong> Rs. <?= number_format($order['total_amount'], 2) ?></p>
                        <p class="mb-1"><strong>Payment:</strong> <?= ucfirst($order['payment_method']) ?></p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">Completed</span></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            😕 You haven't placed any orders yet.
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
