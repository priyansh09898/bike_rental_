<?php
/**
 * Database Structure Fix Script
 * This script will check and fix the orders table structure
 */

include 'config.php';

echo "<h2>Database Structure Fix</h2>";

// Check current orders table structure
echo "<h3>Current Orders Table Structure:</h3>";
$result = $conn->query("DESCRIBE orders");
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
    echo "Error describing orders table: " . $conn->error;
}

// Check if bike_id column exists
$check_bike_id = $conn->query("SHOW COLUMNS FROM orders LIKE 'bike_id'");
if ($check_bike_id->num_rows > 0) {
    echo "<h3>⚠️ ISSUE FOUND: bike_id column exists in orders table</h3>";
    echo "<p>The orders table has a bike_id column that shouldn't be there. This is causing the error.</p>";
    
    echo "<h4>Options to fix this:</h4>";
    echo "<ol>";
    echo "<li><strong>Remove the bike_id column</strong> (Recommended) - The bike_id should only be in order_items table</li>";
    echo "<li><strong>Add a default value</strong> to the bike_id column</li>";
    echo "</ol>";
    
    echo "<h4>To fix this issue, run one of these SQL commands:</h4>";
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007bff;'>";
    echo "<strong>Option 1 (Recommended): Remove bike_id column</strong><br>";
    echo "<code>ALTER TABLE orders DROP COLUMN bike_id;</code>";
    echo "</div>";
    
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #ffc107;'>";
    echo "<strong>Option 2: Add default value to bike_id column</strong><br>";
    echo "<code>ALTER TABLE orders MODIFY COLUMN bike_id INT DEFAULT NULL;</code>";
    echo "</div>";
    
    echo "<p><strong>Note:</strong> Option 1 is recommended because the bike_id should only be stored in the order_items table for proper database normalization.</p>";
    
} else {
    echo "<h3>✅ Orders table structure looks correct</h3>";
    echo "<p>The orders table doesn't have a bike_id column, which is correct.</p>";
}

// Check order_items table structure
echo "<h3>Order Items Table Structure:</h3>";
$result = $conn->query("DESCRIBE order_items");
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
    echo "Error describing order_items table: " . $conn->error;
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If you see a bike_id column in the orders table, remove it using the SQL command above</li>";
echo "<li>Test the place_order.php functionality</li>";
echo "<li>Delete this fix script after resolving the issue</li>";
echo "</ol>";

$conn->close();
?>

