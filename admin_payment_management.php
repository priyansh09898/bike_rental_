<?php
session_start();
include 'config.php';

// Make sure the user is an admin (simple check, replace with actual login system)
if ($_SESSION['user_role'] != 'admin') {
    die("Access Denied");
}

// Check if a status update is needed
if (isset($_POST['update_status'])) {
    $payment_id = $_POST['payment_id'];
    $new_status = $_POST['new_status'];

    // Update payment status in the database
    $sql = "UPDATE payments SET payment_status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $payment_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch payment details
$sql = "SELECT p.id, p.payment_date, o.id AS order_id, o.total, p.razorpay_payment_id, p.payment_status
        FROM payments p
        JOIN orders o ON p.order_id = o.id
        ORDER BY p.payment_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Payment Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { width: 90%; margin: 30px auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        button { background-color: #28a745; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        button:hover { background-color: #218838; }
        select { padding: 5px 10px; }
        .status-col { width: 150px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Payment Management</h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Total Amount</th>
                <th>Payment ID</th>
                <th>Status</th>
                <th>Payment Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($payment = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $payment['order_id']; ?></td>
                <td>₹<?php echo $payment['total']; ?></td>
                <td><?php echo $payment['razorpay_payment_id']; ?></td>
                <td>
                    <strong><?php echo ucfirst($payment['payment_status']); ?></strong>
                </td>
                <td><?php echo $payment['payment_date']; ?></td>
                <td class="status-col">
                    <!-- Update Payment Status Form -->
                    <form method="POST">
                        <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                        <select name="new_status">
                            <option value="Completed" <?php if ($payment['payment_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                            <option value="Pending" <?php if ($payment['payment_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Failed" <?php if ($payment['payment_status'] == 'Failed') echo 'selected'; ?>>Failed</option>
                        </select>
                        <button type="submit" name="update_status">Update Status</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>

<?php
$stmt->close();
?>
