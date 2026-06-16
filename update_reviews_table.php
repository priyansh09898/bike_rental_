<?php
/**
 * Update Reviews Table Structure
 * This script will add the new rating fields to the reviews table
 */

include 'config.php';

echo "<h2>Update Reviews Table Structure</h2>";

// Check if reviews table exists
$check_table = $conn->query("SHOW TABLES LIKE 'reviews'");
if ($check_table->num_rows == 0) {
    echo "<p>❌ Reviews table does not exist!</p>";
    echo "<h3>Creating reviews table...</h3>";
    
    $create_sql = "CREATE TABLE `reviews` (
        `id` int NOT NULL AUTO_INCREMENT,
        `order_id` int NOT NULL,
        `user_id` int NOT NULL,
        `rating` tinyint NOT NULL,
        `bike_quality` tinyint DEFAULT NULL,
        `service_quality` tinyint DEFAULT NULL,
        `value_money` tinyint DEFAULT NULL,
        `review` text NOT NULL,
        `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `order_id` (`order_id`),
        KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
    
    if ($conn->query($create_sql)) {
        echo "<p>✅ Reviews table created successfully!</p>";
    } else {
        echo "<p>❌ Error creating reviews table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>✅ Reviews table exists</p>";
    
    // Show current structure
    echo "<h3>Current Structure:</h3>";
    $result = $conn->query("DESCRIBE reviews");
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
        'bike_quality' => 'tinyint DEFAULT NULL',
        'service_quality' => 'tinyint DEFAULT NULL',
        'value_money' => 'tinyint DEFAULT NULL'
    ];
    
    echo "<h3>Checking for missing columns...</h3>";
    foreach ($required_columns as $column => $definition) {
        $check = $conn->query("SHOW COLUMNS FROM reviews LIKE '$column'");
        if ($check->num_rows == 0) {
            echo "<p>❌ Missing column: $column</p>";
            echo "<p>Adding column: $column</p>";
            
            $alter_sql = "ALTER TABLE reviews ADD COLUMN `$column` $definition";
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
$result = $conn->query("DESCRIBE reviews");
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

echo "<h3>✅ Reviews table is now ready!</h3>";
echo "<p>The rating and review system should now work correctly.</p>";
echo "<p><a href='test_payment_flow.php'>Test Complete Payment Flow</a></p>";

$conn->close();
?>

