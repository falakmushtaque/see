<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];

    // Fetch product details from DB
    $stmt = $conn->prepare("SELECT id, name, image, price FROM desserts WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        $cart = $_SESSION['cart'] ?? [];

        // ✅ Fix image path to absolute path from project root
        $image_path = '../images/' . basename($product['image']); // OR use '/desserts/images/' if needed

        if (isset($cart[$product_id])) {
            $cart[$product_id]['quantity'] += 1;
        } else {
            $cart[$product_id] = [
                'name' => $product['name'],
                'image' => $image_path,
                'price' => $product['price'],
                'quantity' => 1
            ];
        }

        $_SESSION['cart'] = $cart;
    }
    header("Location: cart.php");
}
