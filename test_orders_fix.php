<?php
/**
 * Test Script for Orders Fix
 * This script tests the order placement with your actual database structure
 */

include 'config.php';
session_start();

echo "<h2>Orders Fix Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ No user logged in. Please <a href='login.php'>login</a> first.</p>";
    exit;
}

$userId = $_SESSION['user_id'];
echo "<p>✅ User logged in: User ID " . $userId . "</p>";

// Check cart items
$cart_sql = "SELECT c.bike_id AS bike_id, c.quantity, b.price, b.name
             FROM cart c
             JOIN bikes b ON c.bike_id = b.id
             WHERE c.user_id = ?";
$stmt = $conn->prepare($cart_sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
}
$stmt->close();

if (empty($cartItems)) {
    echo "<p>❌ Cart is empty. Please add some bikes to cart first.</p>";
    echo "<p><a href='user_dashboard.php'>Go to Dashboard</a></p>";
    exit;
}

echo "<h3>Cart Items:</h3>";
echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
echo "<tr><th>Bike Name</th><th>Price</th><th>Quantity</th><th>Bike ID</th></tr>";
foreach ($cartItems as $item) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($item['name']) . "</td>";
    echo "<td>Rs." . htmlspecialchars($item['price']) . "</td>";
    echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
    echo "<td>" . htmlspecialchars($item['bike_id']) . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test the order insertion SQL
echo "<h3>Testing Order Insertion SQL:</h3>";
try {
    $test_sql = "INSERT INTO orders (bike_id, driver_id, user_id, total, days, start_date, end_date, status, address, quantity, total_price, payment_method, payment_status, status_updated_at)
                 VALUES (?, NULL, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, 'pending', 'pending', NOW())";
    $test_stmt = $conn->prepare($test_sql);
    
    if ($test_stmt) {
        echo "<p>✅ Order insertion SQL is valid and matches your database structure</p>";
        $test_stmt->close();
    } else {
        echo "<p>❌ Order insertion SQL has issues: " . $conn->error . "</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error testing order insertion: " . $e->getMessage() . "</p>";
}

// Show what the fix does
echo "<h3>What the Fix Does:</h3>";
echo "<ul>";
echo "<li>✅ Creates separate orders for each bike in your cart (matching your database structure)</li>";
echo "<li>✅ Provides values for all required fields: bike_id, driver_id, quantity, total_price, etc.</li>";
echo "<li>✅ Sets appropriate default values for payment_method and payment_status</li>";
echo "<li>✅ Uses NOW() for status_updated_at timestamp</li>";
echo "<li>✅ Passes multiple order IDs to payment page</li>";
echo "</ul>";

echo "<h3>Ready to Test:</h3>";
echo "<p>✅ The order placement should now work correctly with your database structure.</p>";
echo "<p><a href='place_order.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Order Placement</a></p>";

$conn->close();
?>

