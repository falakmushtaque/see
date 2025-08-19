<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
$user_id = $_SESSION['user_id'];

// Get user info
$user_stmt = $conn->prepare("SELECT name, email, address, contact FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

// Filters
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$payment_method = $_GET['payment_method'] ?? '';

$query = "SELECT * FROM orders WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if ($start_date) {
    $query .= " AND created_at >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if ($end_date) {
    $query .= " AND created_at <= ?";
    $params[] = $end_date . " 23:59:59";
    $types .= "s";
}
if ($min_price !== '') {
    $query .= " AND total_amount >= ?";
    $params[] = $min_price;
    $types .= "d";
}
if ($max_price !== '') {
    $query .= " AND total_amount <= ?";
    $params[] = $max_price;
    $types .= "d";
}
if ($payment_method === 'cod') {
    $query .= " AND payment_method = ?";
    $params[] = 'cod';
    $types .= "s";
} elseif ($payment_method === 'card') {
    $query .= " AND payment_method IN (?, ?)";
    $params[] = 'debit';
    $params[] = 'credit';
    $types .= "ss";
}


$query .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing & Invoices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: linear-gradient(to right, #fff0f0, #ffe9e9);
            font-family: 'Segoe UI', sans-serif;
        }
        .main-card {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            margin-top: 40px;
        }
        .invoice-entry {
            border-bottom: 1px dashed #ddd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .btn-invoice {
            background-color: #d62828;
            color: white;
        }
        .btn-invoice:hover {
            background-color: #b71c1c;
        }
        .section-title {
            font-weight: bold;
            color: #6f1d1b;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="main-card">
        <h2 class="text-center mb-4">🧾 My Billing & Invoices</h2>

        <h5 class="section-title">👤 Customer Information</h5>
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        <p><strong>Contact:</strong> <?= htmlspecialchars($user['contact']) ?></p>

        <hr>
        <h5 class="section-title">📊 Filters</h5>
        <form class="row g-3 mb-4" method="get">
            <div class="col-md-3">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
            </div>
            <div class="col-md-3">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
            </div>
            <div class="col-md-2">
                <label>Min Price</label>
                <input type="number" name="min_price" class="form-control" value="<?= $min_price ?>">
            </div>
            <div class="col-md-2">
                <label>Max Price</label>
                <input type="number" name="max_price" class="form-control" value="<?= $max_price ?>">
            </div>
            <div class="col-md-2">
    <label>Payment</label>
    <select name="payment_method" class="form-select">
        <option value="">All</option>
        <option value="card" <?= $payment_method === 'card' ? 'selected' : '' ?>>Card (Debit/Credit)</option>
        <option value="cod" <?= $payment_method === 'cod' ? 'selected' : '' ?>>Cash on Delivery</option>
    </select>
</div>

            <div class="col-md-12">
                <button type="submit" class="btn btn-dark">🔍 Apply Filters</button>
                 <button type="reset" class="btn btn-info">Reset</button>
				 <a href ="dashboard.php" class="btn btn-success">Back to dashbaord</a>
            </div>
			
        </form>

        <h5 class="section-title">📦 Your Orders</h5>
        <?php if ($orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <?php
                $count_stmt = $conn->prepare("SELECT COUNT(*) AS total_items FROM order_items WHERE order_id = ?");
                $count_stmt->bind_param("i", $order['id']);
                $count_stmt->execute();
                $item_count = $count_stmt->get_result()->fetch_assoc()['total_items'];
                ?>
                <div class="invoice-entry row align-items-center">
                    <div class="col-md-8">
                        <h6>Order #<?= $order['id'] ?> — Rs. <?= number_format($order['total_amount'], 2) ?></h6>
                        <p class="mb-1"><strong>Date:</strong> <?= date('d M Y h:i A', strtotime($order['created_at'])) ?></p>
                        <?php
$payment_label = match($order['payment_method']) {
    'debit', 'credit' => 'Card ('.ucfirst($order['payment_method']).')',
    'cod' => 'Cash on Delivery',
    default => ucfirst($order['payment_method']),
};
?>
<p class="mb-1"><strong>Payment:</strong> <?= $payment_label ?></p>

                        <p class="mb-1"><strong>Items:</strong> <?= $item_count ?></p>
                        <p class="mb-0"><strong>Delivery:</strong> <?= htmlspecialchars($order['address']) ?></p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="invoice.php?id=<?= $order['id'] ?>" class="btn btn-invoice">📄 View Invoice</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-warning text-center">No invoices found for selected filters.</div>
        <?php endif; ?>

        <hr>
        <h5 class="section-title">📈 Monthly Spending</h5>
        <canvas id="spendingChart" height="100"></canvas>
    </div>
	
</div>

<script>
fetch('monthly_spending.php')
    .then(res => res.json())
    .then(data => {
        new Chart(document.getElementById('spendingChart'), {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Total Spent (Rs.)',
                    data: data.totals,
                    backgroundColor: '#d62828'
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
</body>
</html>
