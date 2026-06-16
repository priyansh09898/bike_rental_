<?php
session_start();
include 'config.php'; // Include your database connection file
include 'admin_navbar.php'; // Include your admin navbar

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $orderId = intval($_POST['order_id']);
    $status = $_POST['status'];
    
    if (!in_array($status, ['Pending', 'Shipped', 'Delivered', 'Cancelled'])) {
        echo "Invalid status value.";
        exit;
    }

    $sql = "UPDATE orders SET status = ?, status_updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Database prepare error: " . $conn->error);
    }
    
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo "Order status updated successfully.";
    } else {
        echo "Failed to update order status.";
    }
    
    $stmt->close();
    header("Refresh: 2; url=manage_orders.php"); // Redirect to manage orders page after 2 seconds
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Order Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'admin_navbar.php'; // Include your admin navbar ?>

    <div class="container mt-5 pt-5">
        <h1>Update Order Status</h1>
        <form action="update_order_status.php" method="post">
            <div class="mb-3">
                <label for="order_id" class="form-label">Order ID</label>
                <input type="number" class="form-control" id="order_id" name="order_id" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Order Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <button type="submit" name="update_order" class="btn btn-primary">Update Status</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
