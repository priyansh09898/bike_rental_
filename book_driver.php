<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = intval($_POST['order_id']);
    $driverId = intval($_POST['driver_id']);
    $userId = $_SESSION['user_id'];

    // 1. Assign driver to the order
    $stmt = $conn->prepare("UPDATE orders SET driver_id = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $driverId, $orderId, $userId);
    $stmt->execute();
    $stmt->close();

    // 2. Update driver status to "Booked"
    $stmt = $conn->prepare("UPDATE drivers SET status = 'Booked' WHERE id = ?");
    $stmt->bind_param("i", $driverId);
    $stmt->execute();
    $stmt->close();

    $_SESSION['message'] = "Driver assigned successfully!";
    header("Location: user_order_history.php");
    exit;
} else {
    header("Location: user_order_history.php");
    exit;
}
