<?php
ob_start();
session_start();
include 'config.php'; // DB connection
include 'user_navbar.php'; // User navbar

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Handle order cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];

    $sql = "UPDATE orders SET status = 'Canceled' WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $orderId, $userId);

    if ($stmt->execute()) {
        $message = "Order canceled successfully.";
    } else {
        $error = "Failed to cancel the order.";
    }

    $stmt->close();
}

// Fetch orders
$sql = "SELECT o.id, o.bike_id, o.quantity, o.total_price, o.status, o.payment_method, 
               o.payment_status, o.created_at, o.status_updated_at, b.name AS bike_name, 
               b.image AS bike_image, b.brand AS bike_brand, b.description AS bike_description
        FROM orders o
        JOIN bikes b ON o.bike_id = b.id
        WHERE o.user_id = ? AND o.status != 'Canceled'
        ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f4f8;
        }
        .container {
            margin-top: 80px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
            background-color: #ffffff;
            border: none;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }
        .card-body {
            padding: 20px;
        }
        .order-header {
            margin-bottom: 20px;
            color: #007bff;
        }
        .btn-more-details {
            background-color: #007bff;
            color: #fff;
        }
        .btn-more-details:hover {
            background-color: #0056b3;
        }
        .modal-header, .modal-footer {
            background-color: #007bff;
            color: white;
        }
        .modal-body {
            background-color: #f0f4f8;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="order-header">Order History</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($orders)): ?>
            <p class="text-center">No orders found.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <?php
                        $imagePath = 'uploads/' . basename($order['bike_image']);
                        ?>
                        <img src="<?= $imagePath ?>" alt="Bike Image">
                        <div class="card-body">
                            <h5 class="card-title">Order ID: <?= htmlspecialchars($order['id']) ?></h5>
                            <p class="card-text">Bike Name: <?= htmlspecialchars($order['bike_name']) ?></p>
                            <p class="card-text">Brand: <?= htmlspecialchars($order['bike_brand']) ?></p>
                            <p class="card-text">Quantity: <?= htmlspecialchars($order['quantity']) ?></p>
                            <p class="card-text">Total Price: Rs.<?= htmlspecialchars($order['total_price']) ?></p>
                            <p class="card-text">Order Date: <?= htmlspecialchars($order['created_at']) ?></p>
                            <button type="button" class="btn btn-more-details mb-2" data-bs-toggle="modal" data-bs-target="#orderModal<?= $order['id'] ?>">
                                More Details
                            </button>
                            <?php if ($order['status'] === 'Pending'): ?>
                                <form action="" method="POST" class="d-inline">
                                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                                    <button type="submit" class="btn btn-danger">Cancel Order</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1" aria-labelledby="orderModalLabel<?= $order['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderModalLabel<?= $order['id'] ?>">Order ID: <?= htmlspecialchars($order['id']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <img src="<?= $imagePath ?>" alt="Bike Image" class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Bike Name:</strong> <?= htmlspecialchars($order['bike_name']) ?></p>
                                        <p><strong>Brand:</strong> <?= htmlspecialchars($order['bike_brand']) ?></p>
                                        <p><strong>Description:</strong> <?= htmlspecialchars($order['bike_description']) ?></p>
                                        <p><strong>Total Price:</strong> Rs.<?= htmlspecialchars($order['total_price']) ?></p>
                                        <p><strong>Order Date:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
                                        <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
                                        <p><strong>Last Updated:</strong> <?= htmlspecialchars($order['status_updated_at']) ?></p>
                                        <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                                        <p><strong>Payment Status:</strong> <?= htmlspecialchars($order['payment_status']) ?></p>
                                        <?php if ($order['status'] === 'Delivered'): ?>
                                            <a href="generate_bill.php?order_id=<?= htmlspecialchars($order['id']) ?>" class="btn btn-primary">Download Bill</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
<?php ob_end_flush(); ?>
</body>
</html>
