<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

// Updated query to join with users table to get user details
$query = "SELECT o.id, o.total_amount, o.status, o.created_at, u.name AS customer_name, u.email 
          FROM orders o
          LEFT JOIN users u ON o.user_id = u.id
          ORDER BY o.created_at DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📦 Orders - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">📦 Orders Overview</h2>
    <a href="dashboard.php" class="btn btn-dark mb-3">Back to Dashboard</a>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Total (Rs.)</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= number_format($row['total_amount'], 2) ?></td>
                            <td>
                                <?php
                                    $badge = 'secondary';
                                    if ($row['status'] == 'Pending') $badge = 'warning';
                                    elseif ($row['status'] == 'Completed') $badge = 'success';
                                    elseif ($row['status'] == 'Cancelled') $badge = 'danger';
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= $row['status'] ?></span>
                            </td>
                            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
                            <<td>
    <a href="order_details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info mb-1">🔍 View</a>
    <a href="invoice.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary mb-1" target="_blank">🧾 Invoice</a>
    
    <?php if ($row['status'] === 'Pending'): ?>
        <a href="update_order_status.php?id=<?= $row['id'] ?>&status=Completed" 
           class="btn btn-sm btn-success mb-1"
           onclick="return confirm('Mark this order as Completed?');">✔ Approve</a>

        <a href="update_order_status.php?id=<?= $row['id'] ?>&status=Cancelled" 
           class="btn btn-sm btn-danger mb-1"
           onclick="return confirm('Cancel this order?');">✖ Cancel</a>
    <?php endif; ?>
</td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No orders found.</div>
    <?php endif; ?>
</div>
</body>
</html>
