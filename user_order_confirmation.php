<?php
session_start();
include 'config.php';

// Fix: Check if order_id exists in URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// If no order_id, redirect to dashboard
if (!$order_id) {
    header("Location: user_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #00b09b, #96c93d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .confirmation-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        h2 { color: #28a745; margin-bottom: 20px; }
        p { color: #555; font-size: 16px; margin-bottom: 20px; }
        a, button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        a:hover, button:hover { background-color: #218838; }
        textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        @keyframes fadeIn { from {opacity:0; transform:scale(0.95);} to {opacity:1; transform:scale(1);} }
    </style>
</head>
<body>

<div class="confirmation-box">
    <h2>🎉 Thank you!</h2>
    <p>Your order has been placed successfully.</p>

    <!-- Rating & Review Form -->
    <form method="POST" action="save_review.php">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <label for="rating">Rate your experience:</label>
        <select name="rating" required>
            <option value="">-- Select Rating --</option>
            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
            <option value="4">⭐⭐⭐⭐ Good</option>
            <option value="3">⭐⭐⭐ Average</option>
            <option value="2">⭐⭐ Poor</option>
            <option value="1">⭐ Very Bad</option>
        </select>

        <textarea name="review" placeholder="Write your review..." required></textarea>
        <button type="submit">Submit Review</button>
    </form>

    <br>
    <a href="user_dashboard.php">Go back to Dashboard</a>
</div>

</body>
</html>
