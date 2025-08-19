<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Count values from DB
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'] ?? 0;
$totalSales = $conn->query("SELECT SUM(total_amount) AS total FROM orders")->fetch_assoc()['total'] ?? 0;
$totalCustomers = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'] ?? 0;
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Desserts Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            padding: 12px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .card h4 {
            font-size: 1.3rem;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">
            <h4 class="text-center mb-4">Admin Panel</h4>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_categories.php">Manage Categories</a>
			<a href="manage_desserts.php">Manage Desserts</a>
            <a href="orders.php">Orders</a>
            <a href="customers.php">Customers</a>
            <a href="reports.php">Reports</a>
            <a href="logout.php" class="text-danger">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h3 class="mb-4">Welcome, <?php echo $_SESSION['admin']; ?> 👋</h3>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card text-bg-primary p-3">
                        <h4>Total Orders</h4>
                        <p class="fs-3"><?php echo $totalOrders; ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-success p-3">
                        <h4>Total Sales</h4>
                        <p class="fs-3">Rs. <?php echo number_format($totalSales); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-warning p-3">
                        <h4>Total Customers</h4>
                        <p class="fs-3"><?php echo $totalCustomers; ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-bg-info p-3">
                        <h4>Total Products</h4>
                        <p class="fs-3"><?php echo $totalProducts; ?></p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5>Quick Links</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="add_category.php" class="btn btn-outline-secondary w-100">📂 Add Category</a>
                </div>
			
                <div class="col-md-4">
                    <a href="add_dessert.php" class="btn btn-outline-secondary w-100">📂 Add Desserts</a>
                </div>
                <div class="col-md-4">
                    <a href="reports.php" class="btn btn-outline-dark w-100">📊 View Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
