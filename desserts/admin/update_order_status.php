<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';

$valid_statuses = ['Pending', 'Completed', 'Cancelled'];

if ($order_id > 0 && in_array($status, $valid_statuses)) {
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Order status updated to $status.";
    } else {
        $_SESSION['error'] = "Failed to update status.";
    }
} else {
    $_SESSION['error'] = "Invalid request.";
}

header("Location: orders.php");
exit();
