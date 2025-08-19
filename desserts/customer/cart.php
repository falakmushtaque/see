<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;

// Check if user is logged in (assuming user info stored in $_SESSION['user'])
$is_logged_in = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">🛒 Your Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-warning">Your cart is empty.</div>
    <?php else: ?>
        <table class="table table-bordered bg-white shadow">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Dessert</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $id => $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" width="70" style="border-radius:5px;">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>Rs. <?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>Rs. <?= number_format($subtotal, 2) ?></td>
                    <td>
                        <form method="POST" action="remove_from_cart.php">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="text-end">
            <h4>Total: <strong>Rs. <?= number_format($total, 2) ?></strong></h4>
        </div>

        <div class="text-end mt-3">
            <form method="POST" action="<?= $is_logged_in ? 'checkout.php' : 'login.php' ?>">
                <button type="submit" class="btn btn-primary">
                    🛒 Proceed to Checkout
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
