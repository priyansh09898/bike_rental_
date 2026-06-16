<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch cart items
$sql = "SELECT c.id AS cart_id, b.id AS bike_id, b.name, b.price, c.quantity
        FROM cart c
        JOIN bikes b ON c.bike_id = b.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$cartItems = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; padding: 30px; }
        .checkout-container { max-width: 600px; margin: auto; background: #fff; border-radius: 10px;
            padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.15); }
        h2,h3 { color: #333; text-align: center; }
        ul { list-style: none; padding: 0; }
        ul li { background: #e8e8e8; margin-bottom: 10px; padding: 10px; border-radius: 5px; }
        textarea,input[type="date"] { width: 100%; padding: 10px; font-size: 14px; border: 1px solid #ccc;
            border-radius: 5px; resize: none; }
        .total { font-size: 18px; text-align: right; margin-top: 15px; }
        button { background: #28a745; color: white; border: none; padding: 12px 20px; font-size: 16px;
            border-radius: 5px; cursor: pointer; width: 100%; margin-top: 20px; }
        button:hover { background: #218838; }
        .empty-cart { text-align: center; font-size: 18px; color: #888; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>

    <?php if (count($cartItems) > 0): ?>
        <form method="POST" action="place_order.php">
            <h3>Your Cart:</h3>
            <ul>
                <?php
                $total = 0;
                foreach ($cartItems as $item):
                    $itemTotal = $item['price'] * $item['quantity'];
                    $total += $itemTotal;
                ?>
                    <li><strong><?= htmlspecialchars($item['name']) ?></strong>
                        × <?= $item['quantity'] ?> — ₹<?= $itemTotal ?></li>
                <?php endforeach; ?>
            </ul>
            

            <h3>Booking Dates:</h3>
            <label>Start Date:</label>
            <input type="date" name="start_date" required><br><br>

            <label>End Date:</label>
            <input type="date" name="end_date" required><br><br>

            <h3>Delivery Address:</h3>
            <textarea name="address" rows="4" placeholder="Enter your delivery address here..." required></textarea>

            <button type="submit">Proceed to Payment</button>
        </form>
    <?php else: ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php endif; ?>
</div>

</body>
</html>
