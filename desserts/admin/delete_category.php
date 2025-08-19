<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$id = intval($_GET['id']);

// Optional: Prevent deleting if desserts exist
$check = $conn->prepare("SELECT id FROM desserts WHERE category_id = ?");
$check->bind_param("i", $id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows > 0) {
    header("Location: manage_categories.php?error=Cannot delete category; desserts exist under it.");
    exit();
}

// Delete the category
$stmt = $conn->prepare("DELETE FROM dessert_categories WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: manage_categories.php?success=Category deleted successfully.");
} else {
    header("Location: manage_categories.php?error=Failed to delete category.");
}
exit();
