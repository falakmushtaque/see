<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Get user's name
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$username = $user['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🍩 Customer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(145deg, #fff4f4, #ffe1ec);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #6f1d1b;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.65);
            border-radius: 1.5rem;
            padding: 30px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(12px);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
        }

        .card-icon {
            font-size: 2rem;
            color: #d62828;
            background-color: #ffe2e2;
            padding: 15px;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .btn-custom {
            background-color: #d62828;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #b71c1c;
        }

        .logout-btn {
            position: absolute;
            top: 25px;
            right: 30px;
        }
    </style>
</head>
<body>

<div class="container py-5 position-relative">
    <a href="logout.php" class="btn btn-danger logout-btn">Logout</a>

    <div class="text-center mb-5">
        <h1 class="dashboard-title">Hello <?= htmlspecialchars($username) ?>, welcome back! 🧁</h1>
        <p class="text-muted">Your personal dessert dashboard — smooth & sweet.</p>
    </div>

    <div class="row g-4">
        

        <div class="col-md-6 col-lg-3">
            <div class="glass-card text-center">
                <div class="card-icon"><i class="bi bi-clock-history"></i></div>
                <h5 class="fw-semibold">My Orders</h5>
                <p class="text-muted">See all past orders</p>
                <a href="orders.php" class="btn btn-custom w-100">My Orders</a>
            </div>
        </div>
		
		
        <div class="col-md-6 col-lg-3">
            <div class="glass-card text-center">
                <div class="card-icon"><i class="bi bi-clock-history"></i></div>
                <h5 class="fw-semibold">Checkout & Payment</h5>
                <p class="text-muted">Pay via card or cash on delivery.</p>
                <a href="checkout.php" class="btn btn-custom w-100">Checkout</a>
            </div>
        </div>
		
		        <div class="col-md-6 col-lg-3">
            <div class="glass-card text-center">
                <div class="card-icon"><i class="bi bi-clock-history"></i></div>
                <h5 class="fw-semibold">Billing & Invoices</h5>
                <p class="text-muted">View order receipts</p>
                <a href="invoice.php" class="btn btn-custom w-100">Invoice</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="glass-card text-center">
                <div class="card-icon"><i class="bi bi-gift-fill"></i></div>
                <h5 class="fw-semibold">Custom Basket</h5>
                <p class="text-muted">Make a personalized gift</p>
                <a href="custom_basket.php" class="btn btn-custom w-100">Create</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
