<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Handle date filter
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$orderFilter = '';
$expenseFilter = '';

if (!empty($startDate) && !empty($endDate)) {
    $orderFilter = " WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
$expenseFilter = " WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
}

// Fetch orders data
$orderQuery = "SELECT COUNT(*) AS total_orders, SUM(total_amount) AS total_income FROM orders $orderFilter";
$orderResult = $conn->query($orderQuery);
$orderData = $orderResult->fetch_assoc();
$totalOrders = $orderData['total_orders'] ?? 0;
$totalIncome = $orderData['total_income'] ?? 0;

// Fetch expenses data
$expenseQuery = "SELECT SUM(amount) AS total_expenses FROM expenses $expenseFilter";
$expenseResult = $conn->query($expenseQuery);
$expenseData = $expenseResult->fetch_assoc();
$totalExpenses = $expenseData['total_expenses'] ?? 0;

// Calculate profit
$netProfit = $totalIncome - $totalExpenses;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dessert Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">📊 Dessert Sales Reports</h2>

    <!-- Filter Form -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">📅 Apply Filter</button>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <a href="reports.php" class="btn btn-secondary w-100">🔄 Clear</a>
        </div>
    </form>

    <!-- Report Cards -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text fs-4"><?= $totalOrders ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Income</h5>
                    <p class="card-text fs-4">Rs. <?= number_format($totalIncome, 2) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Expenses</h5>
                    <p class="card-text fs-4">Rs. <?= number_format($totalExpenses, 2) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit Card -->
    <div class="mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Net Profit</h5>
                <p class="card-text fs-4">Rs. <?= number_format($netProfit, 2) ?></p>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="mt-5">
        <h4>📈 Income vs Expenses vs Profit</h4>
        <canvas id="reportChart" height="100"></canvas>
    </div>

    <div class="mt-5">
        <a href="dashboard.php" class="btn btn-dark">⬅️ Back to Dashboard</a>
    </div>
</div>

<script>
const ctx = document.getElementById('reportChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Income', 'Expenses', 'Profit'],
        datasets: [{
            label: 'Amount (Rs.)',
            data: [<?= $totalIncome ?>, <?= $totalExpenses ?>, <?= $netProfit ?>],
            backgroundColor: ['#198754', '#dc3545', '#ffc107']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            title: { display: true, text: 'Financial Summary' }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rs. ' + value;
                    }
                }
            }
        }
    }
});
</script>
</body>
</html>
