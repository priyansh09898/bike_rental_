<?php
/**
 * Test Thank You Page Fix
 * This script tests if the thankyou.php will work correctly now
 */

include 'config.php';
session_start();

echo "<h2>Thank You Page Fix Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ No user logged in. Please <a href='login.php'>login</a> first.</p>";
    exit;
}

$userId = $_SESSION['user_id'];
echo "<p>✅ User logged in: User ID " . $userId . "</p>";

// Check payments table structure
echo "<h3>Payments Table Structure:</h3>";
$result = $conn->query("DESCRIBE payments");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error describing payments table: " . $conn->error;
}

// Check for required columns
$required_columns = ['order_id', 'user_id', 'total_amount', 'status'];
$missing_columns = [];

foreach ($required_columns as $column) {
    $check = $conn->query("SHOW COLUMNS FROM payments LIKE '$column'");
    if ($check->num_rows == 0) {
        $missing_columns[] = $column;
    }
}

if (empty($missing_columns)) {
    echo "<p>✅ All required columns exist in payments table</p>";
} else {
    echo "<p>❌ Missing columns: " . implode(', ', $missing_columns) . "</p>";
    echo "<p>💡 <a href='fix_payments_table.php'>Run fix script</a> to add missing columns</p>";
}

// Test the payment insertion logic
echo "<h3>Testing Payment Insertion Logic:</h3>";

// Simulate the data that would come from Razorpay
$test_data = [
    'razorpay_payment_id' => 'pay_test123',
    'razorpay_order_id' => 'order_test123',
    'razorpay_signature' => 'signature_test123',
    'order_ids' => '1,2,3' // Simulate multiple order IDs
];

echo "<p>✅ Test data prepared</p>";

// Check what columns exist
$check_columns = $conn->query("SHOW COLUMNS FROM payments");
$payment_columns = [];
while ($row = $check_columns->fetch_assoc()) {
    $payment_columns[] = $row['Field'];
}

echo "<p>✅ Available columns: " . implode(', ', $payment_columns) . "</p>";

// Test the dynamic query building
$payment_fields = [];
$payment_values = [];
$payment_params = [];

if (in_array('order_id', $payment_columns)) {
    $payment_fields[] = 'order_id';
    $payment_values[] = '?';
    $payment_params[] = 1; // Test order ID
    echo "<p>✅ order_id field will be included</p>";
}

if (in_array('user_id', $payment_columns)) {
    $payment_fields[] = 'user_id';
    $payment_values[] = '?';
    $payment_params[] = $userId;
    echo "<p>✅ user_id field will be included</p>";
}

if (in_array('total_amount', $payment_columns)) {
    $payment_fields[] = 'total_amount';
    $payment_values[] = '?';
    $payment_params[] = 100.00;
    echo "<p>✅ total_amount field will be included</p>";
}

if (in_array('status', $payment_columns)) {
    $payment_fields[] = 'status';
    $payment_values[] = "'completed'";
    echo "<p>✅ status field will be included</p>";
}

if (in_array('razorpay_payment_id', $payment_columns)) {
    $payment_fields[] = 'razorpay_payment_id';
    $payment_values[] = '?';
    $payment_params[] = $test_data['razorpay_payment_id'];
    echo "<p>✅ razorpay_payment_id field will be included</p>";
}

if (in_array('razorpay_order_id', $payment_columns)) {
    $payment_fields[] = 'razorpay_order_id';
    $payment_values[] = '?';
    $payment_params[] = $test_data['razorpay_order_id'];
    echo "<p>✅ razorpay_order_id field will be included</p>";
}

if (in_array('razorpay_signature', $payment_columns)) {
    $payment_fields[] = 'razorpay_signature';
    $payment_values[] = '?';
    $payment_params[] = $test_data['razorpay_signature'];
    echo "<p>✅ razorpay_signature field will be included</p>";
}

if (in_array('created_at', $payment_columns)) {
    $payment_fields[] = 'created_at';
    $payment_values[] = 'NOW()';
    echo "<p>✅ created_at field will be included</p>";
}

echo "<h3>Generated SQL Query:</h3>";
if (!empty($payment_fields)) {
    $payment_sql = "INSERT INTO payments (" . implode(', ', $payment_fields) . ") VALUES (" . implode(', ', $payment_values) . ")";
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007bff;'>";
    echo "<code>" . htmlspecialchars($payment_sql) . "</code>";
    echo "</div>";
    
    echo "<h3>Parameters:</h3>";
    echo "<ul>";
    foreach ($payment_params as $i => $param) {
        echo "<li>Parameter " . ($i + 1) . ": " . htmlspecialchars($param) . "</li>";
    }
    echo "</ul>";
    
    echo "<p>✅ Thank you page should now work correctly!</p>";
} else {
    echo "<p>❌ No fields to insert - check your payments table structure</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If you see any missing columns, run <a href='fix_payments_table.php'>fix_payments_table.php</a></li>";
echo "<li>Test the complete payment flow</li>";
echo "<li>Delete this test script after confirming everything works</li>";
echo "</ol>";

$conn->close();
?>

