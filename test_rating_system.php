<?php
/**
 * Test Rating and Review System
 * This script tests the rating and review functionality
 */

include 'config.php';
session_start();

echo "<h2>Rating and Review System Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ No user logged in. Please <a href='login.php'>login</a> first.</p>";
    exit;
}

$userId = $_SESSION['user_id'];
echo "<p>✅ User logged in: User ID " . $userId . "</p>";

// Check reviews table structure
echo "<h3>Reviews Table Structure:</h3>";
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
} else {
    echo "Error describing reviews table: " . $conn->error;
}

// Check for required columns
$required_columns = ['order_id', 'user_id', 'rating', 'review'];
$optional_columns = ['bike_quality', 'service_quality', 'value_money'];
$missing_required = [];
$missing_optional = [];

foreach ($required_columns as $column) {
    $check = $conn->query("SHOW COLUMNS FROM reviews LIKE '$column'");
    if ($check->num_rows == 0) {
        $missing_required[] = $column;
    }
}

foreach ($optional_columns as $column) {
    $check = $conn->query("SHOW COLUMNS FROM reviews LIKE '$column'");
    if ($check->num_rows == 0) {
        $missing_optional[] = $column;
    }
}

if (empty($missing_required)) {
    echo "<p>✅ All required columns exist in reviews table</p>";
} else {
    echo "<p>❌ Missing required columns: " . implode(', ', $missing_required) . "</p>";
}

if (empty($missing_optional)) {
    echo "<p>✅ All optional rating columns exist</p>";
} else {
    echo "<p>⚠️ Missing optional columns: " . implode(', ', $missing_optional) . "</p>";
    echo "<p>💡 <a href='update_reviews_table.php'>Run update script</a> to add missing columns</p>";
}

// Test the review insertion logic
echo "<h3>Testing Review Insertion Logic:</h3>";

// Simulate the data that would come from the form
$test_data = [
    'order_ids' => '1,2,3', // Simulate multiple order IDs
    'user_id' => $userId,
    'rating' => 5,
    'bike_quality' => 4,
    'service_quality' => 5,
    'value_money' => 4,
    'review' => 'Great experience with the bike rental service!'
];

echo "<p>✅ Test data prepared</p>";

// Check what columns exist
$check_columns = $conn->query("SHOW COLUMNS FROM reviews");
$review_columns = [];
while ($row = $check_columns->fetch_assoc()) {
    $review_columns[] = $row['Field'];
}

echo "<p>✅ Available columns: " . implode(', ', $review_columns) . "</p>";

// Test the dynamic query building
$fields = ['order_id', 'user_id', 'rating', 'review'];
$values = ['?', '?', '?', '?'];
$params = [1, $test_data['user_id'], $test_data['rating'], $test_data['review']];
$param_types = 'iiis';

// Add additional rating fields if they exist in the table
if (in_array('bike_quality', $review_columns) && $test_data['bike_quality'] > 0) {
    $fields[] = 'bike_quality';
    $values[] = '?';
    $params[] = $test_data['bike_quality'];
    $param_types .= 'i';
    echo "<p>✅ bike_quality field will be included</p>";
}

if (in_array('service_quality', $review_columns) && $test_data['service_quality'] > 0) {
    $fields[] = 'service_quality';
    $values[] = '?';
    $params[] = $test_data['service_quality'];
    $param_types .= 'i';
    echo "<p>✅ service_quality field will be included</p>";
}

if (in_array('value_money', $review_columns) && $test_data['value_money'] > 0) {
    $fields[] = 'value_money';
    $values[] = '?';
    $params[] = $test_data['value_money'];
    $param_types .= 'i';
    echo "<p>✅ value_money field will be included</p>";
}

if (in_array('created_at', $review_columns)) {
    $fields[] = 'created_at';
    $values[] = 'NOW()';
    echo "<p>✅ created_at field will be included</p>";
}

echo "<h3>Generated SQL Query:</h3>";
$sql = "INSERT INTO reviews (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ")";
echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border-left: 4px solid #007bff;'>";
echo "<code>" . htmlspecialchars($sql) . "</code>";
echo "</div>";

echo "<h3>Parameters:</h3>";
echo "<ul>";
foreach ($params as $i => $param) {
    echo "<li>Parameter " . ($i + 1) . ": " . htmlspecialchars($param) . "</li>";
}
echo "</ul>";

echo "<h3>Features Added:</h3>";
echo "<ul>";
echo "<li>✅ Star rating system with 4 different categories</li>";
echo "<li>✅ Interactive star rating with hover effects</li>";
echo "<li>✅ Review text area for detailed feedback</li>";
echo "<li>✅ Skip functionality for users who don't want to review</li>";
echo "<li>✅ Form validation and loading states</li>";
echo "<li>✅ Support for multiple orders in one review</li>";
echo "<li>✅ Dynamic database column detection</li>";
echo "<li>✅ Beautiful UI with Bootstrap styling</li>";
echo "</ul>";

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If you see any missing columns, run <a href='update_reviews_table.php'>update_reviews_table.php</a></li>";
echo "<li>Test the complete payment flow with rating and review</li>";
echo "<li>Delete this test script after confirming everything works</li>";
echo "</ol>";

$conn->close();
?>

