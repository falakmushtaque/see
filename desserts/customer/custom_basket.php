<?php
session_start();
include '../includes/db.php';

$categories = $conn->query("SELECT * FROM dessert_categories");
$desserts = $conn->query("SELECT d.*, c.category_name FROM desserts d JOIN dessert_categories c ON d.category_id = c.id");

// Initialize session basket
if (!isset($_SESSION['custom_basket'])) {
    $_SESSION['custom_basket'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dessert_id'])) {
    $id = $_POST['dessert_id'];
    if (!in_array($id, $_SESSION['custom_basket'])) {
        $_SESSION['custom_basket'][] = $id;
    }
    header("Location: custom_basket.php");
    exit();
}

if (isset($_GET['remove'])) {
    $rid = $_GET['remove'];
    $_SESSION['custom_basket'] = array_diff($_SESSION['custom_basket'], [$rid]);
    header("Location: custom_basket.php");
    exit();
}

// Load items in basket
$basket_items = [];
$total_price = 0;
if (!empty($_SESSION['custom_basket'])) {
    $ids = implode(',', array_map('intval', $_SESSION['custom_basket']));
    $basket_query = $conn->query("SELECT * FROM desserts WHERE id IN ($ids)");
    while ($row = $basket_query->fetch_assoc()) {
        $basket_items[] = $row;
        $total_price += $row['price'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🎂 Build Your Custom Dessert Basket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fff7f0, #ffefef);
            font-family: 'Segoe UI', sans-serif;
        }
        .category-badge {
            background: #f28482;
            color: white;
            border-radius: 12px;
            padding: 4px 10px;
            font-size: 0.8rem;
        }
        .basket {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
        }
        .dessert-card img {
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="index.php">🍰 Sweet Bites</a>
        <div class="collapse navbar-collapse justify-content-end">
            <a class="btn btn-outline-danger" href="dashboard.php">Dashboard</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row">
        <!-- Dessert List -->
        <div class="col-md-8">
            <h3 class="mb-3 text-dark">🎯 Choose Your Desserts</h3>
            <div class="row">
                <?php while ($dessert = $desserts->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card dessert-card shadow-sm">
                            <img src="<?= $dessert['image'] ?>" class="card-img-top" alt="Dessert">
                            <div class="card-body">
                                <h6 class="fw-bold"><?= htmlspecialchars($dessert['name']) ?></h6>
                                <p class="text-muted mb-1">Rs. <?= number_format($dessert['price']) ?></p>
                                <span class="category-badge"><?= $dessert['category_name'] ?></span>
                                <form method="POST" class="mt-2">
                                    <input type="hidden" name="dessert_id" value="<?= $dessert['id'] ?>">
                                    <button class="btn btn-sm btn-danger w-100">➕ Add to Basket</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Custom Basket -->
        <div class="col-md-4">
            <div class="basket">
                <h5 class="mb-3">🧺 Your Basket</h5>
                <?php if (count($basket_items) > 0): ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($basket_items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= htmlspecialchars($item['name']) ?>
                                <a href="?remove=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Total:</strong> Rs. <?= number_format($total_price) ?></p>
                    <a href="checkout_custom_basket.php" class="btn btn-success w-100">🧾 Proceed to Checkout</a>
                <?php else: ?>
                    <p class="text-muted">No desserts selected yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
