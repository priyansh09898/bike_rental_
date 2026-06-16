<?php
session_start();
include 'config.php'; // Include your database configuration

// Fetch POST data from Razorpay
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? null;
$razorpay_order_id = $_POST['razorpay_order_id'] ?? null;
$razorpay_signature = $_POST['razorpay_signature'] ?? null;
$order_ids_param = $_POST['order_ids'] ?? $_POST['order_id'] ?? null; // Handle both formats

// Check for missing data
if (!$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature || !$order_ids_param) {
    die("Required data missing from POST request.");
}

// Parse order IDs
$order_ids = explode(',', $order_ids_param);
$order_ids = array_map('intval', $order_ids);
$order_ids = array_filter($order_ids); // Remove empty values

if (empty($order_ids)) {
    die("No valid order IDs found.");
}

// Update order status to 'paid' for all orders
$placeholders = str_repeat('?,', count($order_ids) - 1) . '?';
$update_sql = "UPDATE orders SET status = 'paid', payment_status = 'completed' WHERE id IN ($placeholders)";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param(str_repeat('i', count($order_ids)), ...$order_ids);
$update_stmt->execute();
$update_stmt->close();

// Check what columns exist in payments table
$check_columns = $conn->query("SHOW COLUMNS FROM payments");
$payment_columns = [];
while ($row = $check_columns->fetch_assoc()) {
    $payment_columns[] = $row['Field'];
}

// Get user ID from first order
$user_sql = "SELECT user_id FROM orders WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $order_ids[0]);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();
$user_id = $user_data['user_id'];
$user_stmt->close();

// Calculate total amount
$total_sql = "SELECT SUM(total) as total_amount FROM orders WHERE id IN ($placeholders)";
$total_stmt = $conn->prepare($total_sql);
$total_stmt->bind_param(str_repeat('i', count($order_ids)), ...$order_ids);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_data = $total_result->fetch_assoc();
$total_amount = $total_data['total_amount'];
$total_stmt->close();

// Build payment insert query based on available columns
$payment_fields = [];
$payment_values = [];
$payment_params = [];

if (in_array('order_id', $payment_columns)) {
    $payment_fields[] = 'order_id';
    $payment_values[] = '?';
    $payment_params[] = $order_ids[0]; // Use first order ID
}

if (in_array('user_id', $payment_columns)) {
    $payment_fields[] = 'user_id';
    $payment_values[] = '?';
    $payment_params[] = $user_id;
}

if (in_array('total_amount', $payment_columns)) {
    $payment_fields[] = 'total_amount';
    $payment_values[] = '?';
    $payment_params[] = $total_amount;
}

if (in_array('status', $payment_columns)) {
    $payment_fields[] = 'status';
    $payment_values[] = "'completed'";
}

if (in_array('razorpay_payment_id', $payment_columns)) {
    $payment_fields[] = 'razorpay_payment_id';
    $payment_values[] = '?';
    $payment_params[] = $razorpay_payment_id;
}

if (in_array('razorpay_order_id', $payment_columns)) {
    $payment_fields[] = 'razorpay_order_id';
    $payment_values[] = '?';
    $payment_params[] = $razorpay_order_id;
}

if (in_array('razorpay_signature', $payment_columns)) {
    $payment_fields[] = 'razorpay_signature';
    $payment_values[] = '?';
    $payment_params[] = $razorpay_signature;
}

if (in_array('created_at', $payment_columns)) {
    $payment_fields[] = 'created_at';
    $payment_values[] = 'NOW()';
}

// Insert payment record if we have fields to insert
if (!empty($payment_fields)) {
    $payment_sql = "INSERT INTO payments (" . implode(', ', $payment_fields) . ") VALUES (" . implode(', ', $payment_values) . ")";
    $payment_stmt = $conn->prepare($payment_sql);
    
    if ($payment_stmt && !empty($payment_params)) {
        // Build parameter types based on field types
        $param_types = '';
        foreach ($payment_params as $param) {
            if (is_int($param)) {
                $param_types .= 'i'; // integer
            } elseif (is_float($param)) {
                $param_types .= 'd'; // double/decimal
            } else {
                $param_types .= 's'; // string
            }
        }
        
        $payment_stmt->bind_param($param_types, ...$payment_params);
        $payment_stmt->execute();
        $payment_stmt->close();
    } elseif ($payment_stmt) {
        $payment_stmt->execute();
        $payment_stmt->close();
    }
}

// Redirect to success page
header("Location: order_success.php?order_ids=" . urlencode(implode(',', $order_ids)));
exit;
?>
