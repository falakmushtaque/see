<?php
include '../includes/db.php';

// Fetch all categories
$categories = $conn->query("SELECT * FROM dessert_categories");

// Set category_id if passed, sanitize using intval
$selected_category = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Fetch desserts based on category
if ($selected_category > 0) {
    $stmt = $conn->prepare("SELECT d.*, c.category_name FROM desserts d 
                            JOIN dessert_categories c ON d.category_id = c.id 
                            WHERE c.id = ?");
    $stmt->bind_param("i", $selected_category);
} else {
    $stmt = $conn->prepare("SELECT d.*, c.category_name FROM desserts d 
                            JOIN dessert_categories c ON d.category_id = c.id");
}
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Desert Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4 text-center">🍮 Browse Dessert Categories</h2>

<br>
    <!-- Category Filter -->
    <div class="mb-4">
        <form method="get" class="row">
            <div class="col-md-4">
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Filter by Category --</option>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= $selected_category == $cat['id'] ? 'selected' : '' ?>>
                            <?= $cat['category_name'] ?> - <?= $cat['region'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </form>
    </div>

    <!-- Dessert Items -->
    <div class="row">
        <?php if ($items->num_rows > 0): ?>
            <?php while ($item = $items->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="<?= $item['image'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $item['name'] ?></h5>
                            <p class="card-text"><?= $item['description'] ?></p>
                            <p class="card-text fw-bold">Rs <?= $item['price'] ?> | Qty: <?= $item['quantity'] ?></p>
                            <form method="post" action="add_to_cart.php" class="mt-auto">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <button class="btn btn-primary w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-danger fw-bold">No desserts found for this category.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
