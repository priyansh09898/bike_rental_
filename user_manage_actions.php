<?php
session_start();
include 'config.php'; // Include your database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Handle adding to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $bikeId = intval($_POST['bike_id']);

    // Check if the bike is already in the cart
    $sql = "SELECT id FROM cart WHERE bike_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bikeId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $itemInCart = $result->fetch_assoc();
    $stmt->close();

    if (!$itemInCart) {
        // Add bike to cart
        $sql = "INSERT INTO cart (user_id, bike_id, quantity) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $bikeId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: user_dashboard.php"); // Redirect to dashboard page
    exit;
}

// Handle adding to wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_wishlist'])) {
    $bikeId = intval($_POST['bike_id']);

    // Check if the bike is already in the wishlist
    $sql = "SELECT id FROM wishlist WHERE bike_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bikeId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $itemInWishlist = $result->fetch_assoc();
    $stmt->close();

    if (!$itemInWishlist) {
        // Add bike to wishlist
        $sql = "INSERT INTO wishlist (user_id, bike_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $bikeId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: user_dashboard.php"); // Redirect to dashboard page
    exit;
}
