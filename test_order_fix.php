<?php
/**
 * Test Script for Order Placement Fix
 * This script tests if the order placement functionality works correctly
 */

include 'config.php';

echo "<h2>Order Placement Test</h2>";

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ No user logged in. Please <a href='login.php'>login</a> first to test order placement.</p>";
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

// Test database structure
echo "<h3>Database Structure Check:</h3>";
$check_columns = $conn->query("SHOW COLUMNS FROM orders LIKE 'bike_id'");
$has_bike_id = $check_columns->num_rows > 0;

if ($has_bike_id) {
    echo "<p>⚠️ Orders table has bike_id column (this might cause issues)</p>";
    echo "<p>💡 <a href='fix_orders_table.php'>Run database fix script</a></p>";
} else {
    echo "<p>✅ Orders table structure is correct (no bike_id column)</p>";
}

// Test order insertion (dry run)
echo "<h3>Order Insertion Test:</h3>";
try {
    // Test the prepared statement
    $test_sql = "INSERT INTO orders (user_id, total, days, status, address, start_date, end_date) VALUES (?, ?, ?, 'pending', ?, ?, ?)";
    $test_stmt = $conn->prepare($test_sql);
    
    if ($test_stmt) {
        echo "<p>✅ Order insertion SQL is valid</p>";
        $test_stmt->close();
    } else {
        echo "<p>❌ Order insertion SQL has issues: " . $conn->error . "</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error testing order insertion: " . $e->getMessage() . "</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If you see any issues above, fix them first</li>";
echo "<li>Try placing an order using the <a href='place_order.php'>Place Order</a> page</li>";
echo "<li>Delete this test script after confirming everything works</li>";
echo "</ol>";

$conn->close();
?>

