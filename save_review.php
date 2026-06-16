<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle both single order_id and multiple order_ids
    $order_ids_param = $_POST['order_ids'] ?? $_POST['order_id'] ?? '';
    $user_id = intval($_POST['user_id']);
    $rating = intval($_POST['rating']);
    $bike_quality = intval($_POST['bike_quality'] ?? 0);
    $service_quality = intval($_POST['service_quality'] ?? 0);
    $value_money = intval($_POST['value_money'] ?? 0);
    $review = trim($_POST['review']);

    // Validate inputs
    if ($rating < 1 || $rating > 5 || empty($review)) {
        die("Invalid input: Rating must be 1-5 and review cannot be empty");
    }

    // Parse order IDs
    $order_ids = explode(',', $order_ids_param);
    $order_ids = array_map('intval', $order_ids);
    $order_ids = array_filter($order_ids);

    if (empty($order_ids)) {
        die("No valid order IDs found");
    }

    // Check if reviews table has the new columns
    $check_columns = $conn->query("SHOW COLUMNS FROM reviews");
    $review_columns = [];
    while ($row = $check_columns->fetch_assoc()) {
        $review_columns[] = $row['Field'];
    }

    // Insert review for each order
    $success_count = 0;
    foreach ($order_ids as $order_id) {
        // Build the insert query based on available columns
        $fields = ['order_id', 'user_id', 'rating', 'review'];
        $values = ['?', '?', '?', '?'];
        $params = [$order_id, $user_id, $rating, $review];
        $param_types = 'iiis';

        // Add additional rating fields if they exist in the table
        if (in_array('bike_quality', $review_columns) && $bike_quality > 0) {
            $fields[] = 'bike_quality';
            $values[] = '?';
            $params[] = $bike_quality;
            $param_types .= 'i';
        }

        if (in_array('service_quality', $review_columns) && $service_quality > 0) {
            $fields[] = 'service_quality';
            $values[] = '?';
            $params[] = $service_quality;
            $param_types .= 'i';
        }

        if (in_array('value_money', $review_columns) && $value_money > 0) {
            $fields[] = 'value_money';
            $values[] = '?';
            $params[] = $value_money;
            $param_types .= 'i';
        }

        if (in_array('created_at', $review_columns)) {
            $fields[] = 'created_at';
            $values[] = 'NOW()';
        }

        $sql = "INSERT INTO reviews (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ")";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param($param_types, ...$params);
            if ($stmt->execute()) {
                $success_count++;
            }
            $stmt->close();
        }
    }

    if ($success_count > 0) {
        $message = $success_count > 1 ? 
            "✅ Thank you! Your review has been submitted for $success_count orders." : 
            "✅ Thank you! Your review has been submitted.";
        
        echo "<script>
            alert('$message'); 
            window.location.href='user_dashboard.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Error submitting review. Please try again.'); 
            window.history.back();
        </script>";
    }
} else {
    header("Location: user_dashboard.php");
    exit;
}
?>
