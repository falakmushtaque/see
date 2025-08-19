<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

// Fetch categories
$result = $conn->query("SELECT * FROM dessert_categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🍰 Manage Dessert Categories</h2>
        <div>
            <a href="add_category.php" class="btn btn-success">➕ Add New Category</a>
            <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
        </div>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#ID</th>
                        <th>Category Name</th>
                        <th>Region</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['region']); ?></td>
                            <td class="text-center">
                                <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                                <a href="delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?');">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No categories found. Click <a href="add_category.php" class="alert-link">here</a> to add one.
        </div>
    <?php endif; ?>
</div>

</body>
</html>
