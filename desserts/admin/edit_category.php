<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$id = intval($_GET['id']);
$error = "";
$success = "";

// Fetch category
$stmt = $conn->prepare("SELECT * FROM dessert_categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();

if (!$category) {
    header("Location: manage_categories.php?error=Category not found.");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['category_name']);
    $region = trim($_POST['region']);

    if ($name && $region) {
        $stmt = $conn->prepare("UPDATE dessert_categories SET category_name=?, region=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $region, $id);
        if ($stmt->execute()) {
            header("Location: manage_categories.php?success=Category updated successfully.");
            exit();
        } else {
            $error = "Update failed.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-6">
    <h2>✏️ Edit Category</h2>
    <a href="manage_categories.php" class="btn btn-secondary mb-3">⬅️ Back</a>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="category_name" class="form-control" value="<?= htmlspecialchars($category['category_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Region</label>
            <input type="text" name="region" class="form-control" value="<?= htmlspecialchars($category['region']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Update Category</button>
    </form>
</div>
</body>
</html>
