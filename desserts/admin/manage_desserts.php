<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Fetch desserts with category names
$sql = "SELECT d.id, d.name, d.description, d.price, d.image, c.category_name AS category 
        FROM desserts d 
        LEFT JOIN dessert_categories c ON d.category_id = c.id
        ORDER BY d.id DESC";
$result = $conn->query($sql);

// Messages
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Desserts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🍰 Manage Desserts</h2>
        <div>
            <a href="add_dessert.php" class="btn btn-success">➕ Add New Dessert</a>
            <a href="dashboard.php" class="btn btn-dark">⬅️ Back to Dashboard</a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                       <?php
$imagePath = '/desserts/' . $row['image'];  // e.g., /desserts/images/icecream.jpg
$localPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;
?>
<?php if (!empty($row['image']) && file_exists($localPath)): ?>
    <img src="<?= $imagePath ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>" style="height: 200px; object-fit: cover;">
<?php else: ?>
    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
<?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                            <p class="mb-1"><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                            <p><strong>Price:</strong> Rs. <?= number_format($row['price'], 2) ?></p>
                            <div class="d-flex justify-content-between">
                                <a href="edit_dessert.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">✏️ Edit</a>
                                <a href="delete_dessert.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this dessert?');">🗑️ Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No desserts found.</div>
    <?php endif; ?>
</div>

</body>
</html>
