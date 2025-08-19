<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$id = intval($_GET['id']);

// Fetch image filename before deletion
$stmt = $conn->prepare("SELECT image FROM desserts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$dessert = $result->fetch_assoc();

if ($dessert) {
    // Delete image file if exists
    $imagePath = '../' . $dessert['image'];
    if (!empty($dessert['image']) && file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete from database
    $stmt = $conn->prepare("DELETE FROM desserts WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: manage_desserts.php?success=Dessert deleted successfully.");
        exit();
    }
}

header("Location: manage_desserts.php?error=Failed to delete dessert.");
exit();
