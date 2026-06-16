<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// =======================
// Handle Order Cancellation
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order_id'])) {
    $orderId = intval($_POST['cancel_order_id']);

    $check = $conn->prepare("SELECT status FROM orders WHERE id=? AND user_id=?");
    $check->bind_param("ii", $orderId, $userId);
    $check->execute();
    $res = $check->get_result();
    $order = $res->fetch_assoc();
    $check->close();

    if ($order && in_array(strtolower($order['status']), ['pending', 'paid', 'confirmed'])) {
        $update = $conn->prepare("UPDATE orders SET status='Canceled' WHERE id=? AND user_id=?");
        $update->bind_param("ii", $orderId, $userId);
        $update->execute();
        $update->close();
        $_SESSION['cancel_msg'] = "✅ Order #$orderId canceled successfully!";
    } else {
        $_SESSION['cancel_msg'] = "⚠️ Order cannot be canceled at this stage.";
    }

    header("Location: user_order_history.php");
    exit;
}

// =======================
// Fetch Orders
// =======================
$query = "SELECT o.*, b.name AS bike_name, b.brand, b.description, b.image 
          FROM orders o 
          JOIN bikes b ON o.bike_id = b.id 
          WHERE o.user_id = ? 
          ORDER BY o.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .order-card { transition: all 0.3s ease; border-radius: 12px; }
        .order-card:hover { transform: scale(1.02); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .bike-img { height: 180px; width: 100%; object-fit: cover; border-radius: 12px 12px 0 0; }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-3">🛵 Your Order History</h2>

    <?php if (isset($_SESSION['cancel_msg'])): ?>
        <div class="alert alert-info"><?= $_SESSION['cancel_msg']; unset($_SESSION['cancel_msg']); ?></div>
    <?php endif; ?>

    <div class="row">
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card order-card">
                    <img src="uploads/<?= htmlspecialchars($order['image']) ?>" class="bike-img" alt="Bike">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($order['bike_name']) ?></h5>
                        <p class="text-muted mb-1"><b>Brand:</b> <?= htmlspecialchars($order['brand']) ?></p>
                        <p class="mb-1"><b>Status:</b> 
                            <span class="<?= strtolower($order['status']) === 'canceled' ? 'text-danger' : 'text-success' ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </p>
                        <p class="small text-muted"><?= htmlspecialchars($order['created_at']) ?></p>

                        <button class="btn btn-primary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#orderModal<?= $order['id'] ?>">View Details</button>
                    </div>
                </div>
            </div>

            <!-- Order Modal -->
            <div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Order #<?= $order['id'] ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="uploads/<?= htmlspecialchars($order['image']) ?>" class="img-fluid rounded">
                                </div>
                                <div class="col-md-6">
                                    <p><b>Bike:</b> <?= htmlspecialchars($order['bike_name']) ?></p>
                                    <p><b>Brand:</b> <?= htmlspecialchars($order['brand']) ?></p>
                                    <p><b>Description:</b> <?= htmlspecialchars($order['description']) ?></p>
                                    <p><b>Status:</b> <?= htmlspecialchars($order['status']) ?></p>
                                    <p><b>Order Date:</b> <?= htmlspecialchars($order['created_at']) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <?php if (in_array(strtolower($order['status']), ['pending', 'paid', 'confirmed'])): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="cancel_order_id" value="<?= $order['id'] ?>">
                                    <button type="submit" class="btn btn-danger">Cancel Order</button>
                                </form>
                            <?php endif; ?>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
