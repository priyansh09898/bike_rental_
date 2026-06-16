<?php
// =======================
// ENABLE ERROR REPORTING
// =======================
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php'; // ✅ Ensure config.php connects to your 'bike' DB

// =======================
// CHECK USER LOGIN
// =======================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// =======================
// HANDLE ORDER FORM
// =======================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userId     = $_SESSION['user_id'];
    $address    = trim($_POST['address']);
    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];

    // ✅ Validate dates
    if (empty($start_date) || empty($end_date)) {
        die("❌ Invalid booking dates. Please go back and try again.");
    }

    // ✅ Calculate number of days
    $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
    if ($days <= 0) {
        die("❌ End date must be after start date.");
    }

    // =======================
    // STEP 1: FETCH CART ITEMS
    // =======================
    $cart_sql = "SELECT c.bike_id AS bike_id, c.quantity, b.price
                 FROM cart c
                 JOIN bikes b ON c.bike_id = b.id
                 WHERE c.user_id = ?";
    $stmt = $conn->prepare($cart_sql);
    if (!$stmt) {
        die("❌ SQL Error (Cart Query): " . $conn->error);
    }
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    $cartItems = [];
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $total += $row['price'] * $row['quantity'] * $days;
    }
    $stmt->close();

    if ($total <= 0) {
        die("❌ Your cart is empty. Please add bikes before placing an order.");
    }

    // =======================
    // =======================
// STEP 2: INSERT INTO ORDERS
// =======================

$order_ids = [];

foreach ($cartItems as $item) {

    $bike_id = $item['bike_id'];
    $quantity = $item['quantity'];
    $item_total = $item['price'] * $quantity * $days;

    $stmt = $conn->prepare("
        INSERT INTO orders (
            user_id,
            bike_id,
            quantity,
            total_price,
            status,
            payment_method,
            payment_status,
            status_updated_at
        )
        VALUES (
            ?, ?, ?, ?, 'Pending', 'pending', 'Pending', NOW()
        )
    ");

    if (!$stmt) {
        die("❌ SQL Error (Order Insert): " . $conn->error);
    }

    $stmt->bind_param(
        "iiid",
        $userId,
        $bike_id,
        $quantity,
        $item_total
    );

    $stmt->execute();

    $order_ids[] = $stmt->insert_id;

    $stmt->close();
}
    // =======================
    // STEP 3: INSERT ORDER ITEMS (if order_items table exists)
    // =======================
    // Since we're creating separate orders for each bike, we might not need order_items
    // But let's keep this for compatibility in case the system expects it
    $check_order_items = $conn->query("SHOW TABLES LIKE 'order_items'");
    if ($check_order_items->num_rows > 0) {
        foreach ($cartItems as $index => $item) {
            if (empty($item['bike_id'])) {
                die("❌ Missing bike_id in cart item. Please check your cart table.");
            }

            $oi_stmt = $conn->prepare("INSERT INTO order_items (order_id, bike_id, quantity, price)
                                       VALUES (?, ?, ?, ?)");
            if ($oi_stmt === false) {
                die("❌ SQL Error (Order Items Insert): " . $conn->error);
            }
            $oi_stmt->bind_param("iiid", $order_ids[$index], $item['bike_id'], $item['quantity'], $item['price']);
            $oi_stmt->execute();
            $oi_stmt->close();
        }
    }

    // =======================
    // STEP 4: CLEAR CART
    // =======================
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();

    // =======================
    // STEP 5: REDIRECT TO PAYMENT
    // =======================
    // Pass all order IDs to payment page
    $order_ids_param = implode(',', $order_ids);
    header("Location: payment_page.php?order_ids=" . urlencode($order_ids_param));
    exit;
}
?>

<!-- =========================
     CHECKOUT FORM (HTML PART)
     ========================= -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Your Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .order-box {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background: #007bff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            color: white;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<div class="order-box">
    <h3 class="text-center mb-4">🏍️ Confirm Your Booking</h3>
    <form method="POST" action="place_order.php">
        <div class="mb-3">
            <label class="form-label">Delivery Address</label>
            <textarea name="address" class="form-control" placeholder="Enter your full address" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-custom">Place Order</button>
        </div>
    </form>
</div>
</body>
</html>
