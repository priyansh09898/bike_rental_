<?php
/**
 * Fix Payments Table Structure
 * This script will help fix the payments table to match the expected structure
 */

include 'config.php';

echo "<h2>Fix Payments Table Structure</h2>";

// Check if payments table exists
$check_table = $conn->query("SHOW TABLES LIKE 'payments'");
if ($check_table->num_rows == 0) {
    echo "<p>❌ Payments table does not exist!</p>";
    echo "<h3>Creating payments table...</h3>";
    
    $create_sql = "CREATE TABLE `payments` (
        `id` int NOT NULL AUTO_INCREMENT,
        `order_id` int NOT NULL,
        `user_id` int NOT NULL,
        `total_amount` decimal(10,2) NOT NULL,
        `status` varchar(20) DEFAULT 'pending',
        `razorpay_payment_id` varchar(255) DEFAULT NULL,
        `razorpay_order_id` varchar(255) DEFAULT NULL,
        `razorpay_signature` varchar(255) DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `order_id` (`order_id`),
        KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
    
    if ($conn->query($create_sql)) {
        echo "<p>✅ Payments table created successfully!</p>";
    } else {
        echo "<p>❌ Error creating payments table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>✅ Payments table exists</p>";
    
    // Check current structure
    echo "<h3>Current Structure:</h3>";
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
    }
    
    // Check for missing columns and add them
    $required_columns = [
        'order_id' => 'int NOT NULL',
        'user_id' => 'int NOT NULL',
        'total_amount' => 'decimal(10,2) NOT NULL',
        'status' => "varchar(20) DEFAULT 'pending'",
        'razorpay_payment_id' => 'varchar(255) DEFAULT NULL',
        'razorpay_order_id' => 'varchar(255) DEFAULT NULL',
        'razorpay_signature' => 'varchar(255) DEFAULT NULL',
        'created_at' => 'timestamp NULL DEFAULT CURRENT_TIMESTAMP'
    ];
    
    echo "<h3>Checking for missing columns...</h3>";
    foreach ($required_columns as $column => $definition) {
        $check = $conn->query("SHOW COLUMNS FROM payments LIKE '$column'");
        if ($check->num_rows == 0) {
            echo "<p>❌ Missing column: $column</p>";
            echo "<p>Adding column: $column</p>";
            
            $alter_sql = "ALTER TABLE payments ADD COLUMN `$column` $definition";
            if ($conn->query($alter_sql)) {
                echo "<p>✅ Column $column added successfully!</p>";
            } else {
                echo "<p>❌ Error adding column $column: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>✅ Column $column exists</p>";
        }
    }
}

echo "<h3>Final Structure:</h3>";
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
}

echo "<h3>✅ Payments table is now ready!</h3>";
echo "<p>The payment flow should now work correctly.</p>";
echo "<p><a href='test_payment_flow.php'>Test Payment Flow</a></p>";

$conn->close();
?>
