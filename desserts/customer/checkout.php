<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Fetch user data from DB and store in session
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, address, contact FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$_SESSION['user'] = $result->fetch_assoc();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2 card shadow p-4">
            <h3 class="mb-4">🧾 Checkout</h3>

            <form action="process_payment.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" required value="<?= htmlspecialchars($_SESSION['user']['name']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Address</label>
                    <textarea class="form-control" name="address" rows="2" required><?= htmlspecialchars($_SESSION['user']['address']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" class="form-control" name="contact" required value="<?= htmlspecialchars($_SESSION['user']['contact']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="debit">Debit Card</option>
                        <option value="credit">Credit Card</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">💳 Complete Purchase</button>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Customer Dashboard</a>
    </div>
</div>
</body>
</html>
