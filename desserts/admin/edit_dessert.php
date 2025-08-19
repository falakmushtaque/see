<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$id = intval($_GET['id']);
$success = $error = "";

// Fetch categories
$categories = $conn->query("SELECT id, category_name FROM dessert_categories");

// Fetch dessert details
$stmt = $conn->prepare("SELECT * FROM desserts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$dessert = $result->fetch_assoc();

if (!$dessert) {
    header("Location: manage_desserts.php?error=Dessert not found.");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    $imageFilename = $dessert['image']; // keep existing image by default

    // Handle image upload if a new one is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../images/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $imageFilename = 'images/' . uniqid() . '_' . basename($_FILES['image']['name']);
        $imagePath = '../' . $imageFilename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $error = "Image upload failed.";
        }
    }

    if (!empty($name) && $price > 0 && $category_id && empty($error)) {
        $stmt = $conn->prepare("UPDATE desserts SET name=?, description=?, price=?, category_id=?, image=? WHERE id=?");
        $stmt->bind_param("ssdisi", $name, $desc, $price, $category_id, $imageFilename, $id);
        if ($stmt->execute()) {
            header("Location: manage_desserts.php?success=Dessert updated successfully.");
            exit();
        } else {
            $error = "Failed to update dessert.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>✏️ Edit Dessert</h2>
    <a href="manage_desserts.php" class="btn btn-secondary mb-3">⬅️ Back</a>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 col-md-8 mx-auto shadow">
        <div class="mb-3">
            <label class="form-label">Dessert Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($dessert['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($dessert['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (Rs.)</label>
            <input type="number" name="price" class="form-control" min="1" step="0.01" value="<?= $dessert['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $dessert['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <?php if (!empty($dessert['image']) && file_exists('../' . $dessert['image'])): ?>
                <img src="/desserts/<?= $dessert['image'] ?>" height="100">
            <?php else: ?>
                <p>No image</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload New Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Update Dessert</button>
    </form>
</div>
</body>
</html>
