<?php
/**
 * Check Payments Table Structure
 * This script will show the actual structure of your payments table
 */

include 'config.php';

echo "<h2>Payments Table Structure Check</h2>";

// Check if payments table exists
$check_table = $conn->query("SHOW TABLES LIKE 'payments'");
if ($check_table->num_rows == 0) {
    echo "<p>❌ Payments table does not exist!</p>";
    echo "<p>You need to create the payments table first.</p>";
    echo "<h3>SQL to create payments table:</h3>";
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007bff;'>";
    echo "<code>";
    echo "CREATE TABLE `payments` (<br>";
    echo "&nbsp;&nbsp;`id` int NOT NULL AUTO_INCREMENT,<br>";
    echo "&nbsp;&nbsp;`user_id` int NOT NULL,<br>";
    echo "&nbsp;&nbsp;`total_amount` decimal(10,2) NOT NULL,<br>";
    echo "&nbsp;&nbsp;`status` varchar(20) DEFAULT 'pending',<br>";
    echo "&nbsp;&nbsp;`razorpay_payment_id` varchar(255) DEFAULT NULL,<br>";
    echo "&nbsp;&nbsp;`razorpay_order_id` varchar(255) DEFAULT NULL,<br>";
    echo "&nbsp;&nbsp;`razorpay_signature` varchar(255) DEFAULT NULL,<br>";
    echo "&nbsp;&nbsp;`created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,<br>";
    echo "&nbsp;&nbsp;PRIMARY KEY (`id`),<br>";
    echo "&nbsp;&nbsp;KEY `user_id` (`user_id`)<br>";
    echo ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";
    echo "</code>";
    echo "</div>";
    exit;
}

// Show current payments table structure
echo "<h3>Current Payments Table Structure:</h3>";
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

// Check if user_id column exists
$check_user_id = $conn->query("SHOW COLUMNS FROM payments LIKE 'user_id'");
if ($check_user_id->num_rows > 0) {
    echo "<p>✅ user_id column exists in payments table</p>";
} else {
    echo "<p>❌ user_id column does NOT exist in payments table</p>";
    echo "<h3>Fix: Add user_id column</h3>";
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #ffc107;'>";
    echo "<code>ALTER TABLE payments ADD COLUMN user_id int NOT NULL AFTER id;</code>";
    echo "</div>";
}

// Check if Razorpay columns exist
$razorpay_columns = ['razorpay_payment_id', 'razorpay_order_id', 'razorpay_signature'];
foreach ($razorpay_columns as $column) {
    $check = $conn->query("SHOW COLUMNS FROM payments LIKE '$column'");
    if ($check->num_rows > 0) {
        echo "<p>✅ $column column exists</p>";
    } else {
        echo "<p>❌ $column column does NOT exist</p>";
    }
}

$conn->close();
?>

