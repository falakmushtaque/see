<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['custom_basket'])) {
    header("Location: custom_basket.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info for autofill
$stmt = $conn->prepare("SELECT name, address, contact FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Load desserts from basket
$dessert_ids = implode(',', array_map('intval', $_SESSION['custom_basket']));
$desserts = $conn->query("SELECT * FROM desserts WHERE id IN ($dessert_ids)");

$items = [];
$total_price = 0;
while ($row = $desserts->fetch_assoc()) {
    $items[] = $row;
    $total_price += $row['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🧺 Checkout - Custom Basket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fff0f0, #fcd9d9);
        }
        .card {
            border-radius: 16px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2 card shadow p-4">
            <h3 class="mb-4 text-center">🧾 Custom Basket Checkout</h3>

            <h5>🧁 Selected Desserts</h5>
            <ul class="list-group mb-4">
                <?php foreach ($items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <?= htmlspecialchars($item['name']) ?>
                        <span>Rs. <?= number_format($item['price']) ?></span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold bg-light">
                    Total
                    <span>Rs. <?= number_format($total_price) ?></span>
                </li>
            </ul>

            <form action="process_custom_order.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($user['name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Address</label>
                    <textarea name="address" rows="2" class="form-control" required><?= htmlspecialchars($user['address']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact" class="form-control" required value="<?= htmlspecialchars($user['contact']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="card">Card (Debit/Credit)</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success w-100">✅ Confirm & Place Order</button>
            </form>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="custom_basket.php" class="btn btn-outline-secondary">← Back to Basket</a>
    </div>
</div>
</body>
</html>
