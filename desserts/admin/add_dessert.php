<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$success = $error = "";

// Fetch all categories
$categories = $conn->query("SELECT id, category_name FROM dessert_categories");
if (!$categories) {
    die("DB Error fetching categories: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    
    $imageFilename = null;

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $imageFilename = uniqid() . '_' . basename($_FILES['image']['name']);
        $imagePath = $targetDir . $imageFilename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $error = "Image upload failed.";
        }
    }

    if (!empty($name) && $price > 0 && $category_id) {
        $stmt = $conn->prepare("INSERT INTO desserts (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ssdis", $name, $desc, $price, $category_id, $imageFilename);
        if ($stmt->execute()) {
            $success = "Dessert added successfully.";
        } else {
            $error = "Failed to add dessert: " . $stmt->error;
        }
    } else {
        if (empty($error)) {
            $error = "Please fill in all required fields.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🍩 Add New Dessert</h2>
        <div>
            
            <a href="dashboard.php" class="btn btn-dark">⬅️ Back to Dashboard</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" class="card p-4 col-md-8 mx-auto shadow-lg">
        <div class="mb-3">
            <label class="form-label">Dessert Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price (Rs.)</label>
            <input type="number" name="price" class="form-control" min="1" step="0.01" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <button type="submit" class="btn btn-primary w-100">➕ Add Dessert</button>
    </form>
</div>
</body>
</html>
