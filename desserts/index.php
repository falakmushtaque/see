<?php
include 'includes/db.php';

$categories = $conn->query("SELECT * FROM dessert_categories");
$selectedCategory = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($selectedCategory > 0) {
    $desserts = $conn->query("SELECT * FROM desserts WHERE category_id = $selectedCategory");
} else {
    $desserts = $conn->query("SELECT * FROM desserts");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🍰 Sweet Bites - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fancy Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .hero {
            background: linear-gradient(to right, #ffecd2 0%, #fcb69f 100%);
            padding: 80px 0;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .category-buttons .btn {
            margin: 5px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- 🌟 Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="index.php">🍰 Sweet Bites</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link fw-semibold" href="admin/login.php">Admin</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="customer/register.php">Customer</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- 🎯 Hero Section -->
<section class="hero">
    <div class="container">
        <h1>One click dessert provider</h1>
        <p class="lead">Browse dessert categories, explore delicious treats, and shop online!</p>
        <a href="#desserts" class="btn btn-lg btn-danger mt-3">Explore Now</a>
    </div>
</section>

<!-- 🍨 Category Filters -->
<section class="py-4 bg-light" id="desserts">
    <div class="container">
        <h2 class="text-center text-primary mb-4">Choose a Dessert Category</h2>
        <div class="d-flex flex-wrap justify-content-center category-buttons">
            <a href="index.php" class="btn btn-outline-dark <?= $selectedCategory == 0 ? 'active' : '' ?>">All</a>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <a href="?category_id=<?= $cat['id'] ?>" class="btn btn-outline-primary <?= $selectedCategory == $cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['category_name']) ?> - <?= htmlspecialchars($cat['region']) ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- 🍰 Dessert Listings -->
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="text-dark mb-4"><?= $selectedCategory > 0 ? "Desserts in Selected Category" : "All Desserts" ?></h3>
        <div class="row">
            <?php if ($desserts->num_rows > 0): ?>
                <?php while ($item = $desserts->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                                <p class="card-text text-danger fw-semibold">Rs <?= number_format($item['price'], 2) ?></p>

                                <form method="POST" action="customer/add_to_cart.php" class="mt-auto">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="hidden" name="name" value="<?= htmlspecialchars($item['name']) ?>">
                                    <input type="hidden" name="price" value="<?= $item['price'] ?>">
                                    <input type="hidden" name="image" value="<?= htmlspecialchars($item['image']) ?>">
                                    <button type="submit" class="btn btn-success w-100 mt-2">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-muted text-center">No desserts found in this category.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 🚀 Footer -->
<footer class="bg-dark text-white text-center py-4">
    &copy; <?= date('Y') ?> Sweet Bites. All rights reserved.
</footer>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
