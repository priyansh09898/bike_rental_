<?php
ob_start(); 
session_start();
include 'config.php'; // Include your database connection file
include 'admin_navbar.php'; // Include your admin navbar

// Check if the user is logged in and is an admin
// if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
//     header("Location: login.php");
//     exit;
// }

// Handle update order status, payment status, and payment method
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $orderId = intval($_POST['order_id']);
    $status = $_POST['status'];
    $paymentStatus = $_POST['payment_status'];
    $paymentMethod = $_POST['payment_method'];
    
    // Validate inputs
    $validStatuses = ['Pending', 'Processing', 'Completed', 'Delivered', 'Cancelled'];
    $validPaymentStatuses = ['Pending', 'Completed', 'Failed'];
    $validPaymentMethods = ['Credit Card', 'UPI Pay', 'Bank Transfer'];
    
    if (!in_array($status, $validStatuses) || !in_array($paymentStatus, $validPaymentStatuses) || !in_array($paymentMethod, $validPaymentMethods)) {
        die('Invalid input.');
    }

    $sql = "UPDATE orders SET status = ?, payment_status = ?, payment_method = ?, status_updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssi", $status, $paymentStatus, $paymentMethod, $orderId);
        $stmt->execute();
        $stmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }
    header("Location: admin_manage_orders.php");
    exit;
}

// Handle delete order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $orderId = intval($_POST['order_id']);
    
    // Delete the order record
    $sql = "DELETE FROM orders WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }
    header("Location: admin_manage_orders.php");
    exit;
}

// Handle search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT o.id, o.user_id, o.bike_id, o.quantity, o.total_price, o.created_at, o.status, o.payment_status, o.payment_method, o.status_updated_at,
               u.username, u.email, b.name AS bike_name, b.type AS bike_type, b.price AS bike_price, b.image AS bike_image, b.brand AS bike_brand, b.description AS bike_description, b.stock AS bike_stock
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN bikes b ON o.bike_id = b.id
        WHERE u.username LIKE ?
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $searchParam = "%$search%";
    $stmt->bind_param("s", $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    die("Error preparing statement: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            color: #333;
            margin-top: 5rem;
            font-family: 'Arial', sans-serif;
        }
        h1 {
            color: #003366;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        h3 {
            color: #0056b3;
            font-weight: 600;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
        }
        .search-container {
            margin-bottom: 30px;
            position: relative;
        }
        .search-bar {
            border-radius: 25px;
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .search-button {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            border-radius: 25px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <div class="container card-container">
        <h1 class="mt-5">Manage Orders</h1>
        
        <!-- Enhanced Search Bar -->
        <div class="search-container">
            <form action="admin_manage_orders.php" method="get" class="d-flex">
                <input type="text" class="form-control search-bar" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by username...">
                <button class="btn search-button" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <!-- Display Orders -->
        <h3>Current Orders</h3>
        <div class="row">
            <?php if (empty($orders)): ?>
                <p>No orders found.</p>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="uploads/<?php echo htmlspecialchars($order['bike_image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($order['bike_name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title">Order ID: <?php echo htmlspecialchars($order['id']); ?></h5>
                                <p class="card-text">Username: <?php echo htmlspecialchars($order['username']); ?></p>
                                <p class="card-text">Email: <?php echo htmlspecialchars($order['email']); ?></p>
                                <p class="card-text">Bike Name: <?php echo htmlspecialchars($order['bike_name']); ?></p>
                                <p class="card-text">Bike Type: <?php echo htmlspecialchars($order['bike_type']); ?></p>
                                <p class="card-text">Brand: <?php echo htmlspecialchars($order['bike_brand']); ?></p>
                                <p class="card-text">Price: Rs.<?php echo htmlspecialchars($order['bike_price']); ?></p>
                                <p class="card-text">Quantity: <?php echo htmlspecialchars($order['quantity']); ?></p>
                                <p class="card-text">Total Price: RS.<?php echo htmlspecialchars($order['total_price']); ?></p>
                                <p class="card-text">Order Date: <?php echo htmlspecialchars($order['created_at']); ?></p>

                                <!-- Update and Delete Buttons -->
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                                    <p class="card-text">
                                    Status: <span class="badge bg-primary"><?php echo htmlspecialchars($order['status']); ?></span>
                                    </p>
                                    <select name="status" class="form-select d-inline w-auto">
                                        <option value="Pending" <?php echo ($order['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Processing" <?php echo ($order['status'] === 'Processing') ? 'selected' : ''; ?>>Processing</option>
                                        <option value="Completed" <?php echo ($order['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                        <option value="Delivered" <?php echo ($order['status'] === 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="Cancelled" <?php echo ($order['status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>

                                    <?php if ($order['status'] !== 'Cancelled'): ?>
                                        <p class="card-text">
                                        Payment Status: <span class="badge bg-success"><?php echo htmlspecialchars($order['payment_status']); ?></span>
                                        </p>
                                        <select name="payment_status" class="form-select d-inline w-auto">
                                            <option value="Pending" <?php echo ($order['payment_status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Completed" <?php echo ($order['payment_status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Failed" <?php echo ($order['payment_status'] === 'Failed') ? 'selected' : ''; ?>>Failed</option>
                                        </select>

                                        <p class="card-text">
                                        Payment Method: <?php echo htmlspecialchars($order['payment_method']); ?>
                                        </p>
                                        <select name="payment_method" class="form-select d-inline w-auto">
                                            <option value="Credit Card" <?php echo ($order['payment_method'] === 'Credit Card') ? 'selected' : ''; ?>>Credit Card</option>
                                            <option value="UPI Pay" <?php echo ($order['payment_method'] === 'UPI Pay') ? 'selected' : ''; ?>>UPI Pay</option>
                                            <option value="Bank Transfer" <?php echo ($order['payment_method'] === 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                                        </select>
                                    <?php endif; ?>

                                    <button type="submit" name="update_order" class="btn btn-primary ms-2">Update</button>
                                </form>

                                <p class="status-updated">Status Updated At: <?php echo htmlspecialchars($order['status_updated_at']); ?></p>

                                <form method="post" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                                    <button type="submit" name="delete_order" class="btn btn-danger ms-2">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
