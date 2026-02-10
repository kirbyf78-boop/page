<?php
// add_to_cart.php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    
    // Prepare SQL to prevent hacking (SQL Injection)
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_name, price, quantity, status) VALUES (?, ?, ?, 1, 'In Cart')");
    $stmt->bind_param("isd", $user_id, $product_name, $price);

    if ($stmt->execute()) {
        // Success: Redirect back to dashboard with a success flag
        header("Location: dashboard.php?added=success");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>