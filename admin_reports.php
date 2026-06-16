<?php
session_start();
include 'config.php'; // Include your database connection file

// Fetch total sales and order counts
$sql = "SELECT 
            COUNT(id) AS total_orders, 
            SUM(total_price) AS total_sales 
        FROM orders";
$result = $conn->query($sql);
$reportData = $result->fetch_assoc();

// Fetch all orders with bike details including the brand column
$sql = "SELECT o.id, u.username, b.name AS bike_name, b.brand, o.quantity, o.total_price, o.status, o.status_updated_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN bikes b ON o.bike_id = b.id
        ORDER BY o.status_updated_at DESC";
$ordersResult = $conn->query($sql);
$allOrders = $ordersResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            color: #333;
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 80px; /* Adjusted for fixed navbar */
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
        .card-body {
            padding: 20px;
        }
        .card-title {
            color: #007bff;
        }
        .btn-primary, .btn-success {
            margin: 5px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
        }
        .btn-primary:hover, .btn-success:hover {
            opacity: 0.9;
        }
        .report-card {
            margin-bottom: 20px;
        }
        table {
            margin-top: 20px;
        }
        table th, table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <?php include 'admin_navbar.php'; // Include admin navbar ?>

    <div class="container mt-5 pt-5">
        <h2 class="text-center">Reports</h2>
        <div class="row">
            <!-- Total Orders and Sales -->
            <div class="col-md-6">
                <div class="card report-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Orders</h5>
                        <p class="card-text"><?php echo number_format($reportData['total_orders']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card report-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Sales</h5>
                        <p class="card-text">Rs.<?php echo number_format($reportData['total_sales'], 2); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form to download PDF and Excel -->
        <div class="container text-center my-4">
            <form action="admin_generate_pdf.php" method="get" class="d-inline-block">
                <button type="submit" class="btn btn-primary">Download PDF Report</button>
            </form>
        </div>

        <!-- All Orders -->
        <div class="card report-card">
            <div class="card-body">
                <h5 class="card-title">All Orders</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Username</th>
                            <th>Bike</th>
                            <th>Brand</th> <!-- New column for brand -->
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Status Updated At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allOrders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo htmlspecialchars($order['bike_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['brand']); ?></td> <!-- Display bike brand -->
                                <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                                <td>Rs.<?php echo number_format($order['total_price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                <td><?php echo htmlspecialchars($order['status_updated_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
