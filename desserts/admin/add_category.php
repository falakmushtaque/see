<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = trim($_POST['category_name']);
    $region = trim($_POST['region']);

    if (!empty($category_name) && !empty($region)) {
        $stmt = $conn->prepare("INSERT INTO dessert_categories (category_name, region) VALUES (?, ?)");

        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $category_name, $region);
        if ($stmt->execute()) {
            $success = "Category added successfully.";
        } else {
            $error = "Failed to add category.";
        }

        $stmt->close();
    } else {
        $error = "Both fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Add New Dessert Category</h2>
    <form method="POST" class="card p-4 col-md-6 mx-auto shadow-lg">
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" name="category_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="region" class="form-label">Region</label>
            <input type="text" name="region" class="form-control" required>
        </div>
        <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <button type="submit" class="btn btn-primary w-100">Add Category</button>
		
    </form>
	
	<!-- Back to Dashboard Button -->
    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
    </div>
	
</div>
</body>
</html>
