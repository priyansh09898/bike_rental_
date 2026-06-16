<?php
ob_start();
session_start();
include 'config.php';
include 'admin_navbar.php';

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $user_id = $_GET['id'];
} else {
    echo "Invalid or missing user ID.";
    exit();
}

// Fetch user details
$sql_user = "SELECT username, email, first_name, last_name, phone, address_line1, address_line2, city, state, postal_code, country, profile_picture 
             FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
if (!$stmt_user) die("Prepare failed: " . $conn->error);

$stmt_user->bind_param('i', $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $user_details = $result_user->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

$default_profile_image = 'default_profile.jpg';
$profile_image = (!empty($user_details['profile_picture']) && file_exists($user_details['profile_picture']))
    ? $user_details['profile_picture']
    : $default_profile_image;

// Fetch orders
$sql_orders = "
SELECT 
    o.id AS order_id, 
    o.quantity, 
    o.total_price, 
    o.status, 
    o.payment_method, 
    o.payment_status, 
    b.name AS bike_name, 
    b.type AS bike_type, 
    b.price AS bike_price, 
    b.image AS bike_image, 
    b.brand AS bike_brand, 
    o.status_updated_at, 
    o.created_at
FROM orders o
JOIN bikes b ON o.bike_id = b.id
WHERE o.user_id = ?";

$stmt_orders = $conn->prepare($sql_orders);
if (!$stmt_orders) die("Prepare failed: " . $conn->error);

$stmt_orders->bind_param('i', $user_id);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
$orders = $result_orders->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(to right, #e0f7fa, #ffffff); color: #333; margin-top: 5rem; font-family: 'Arial', sans-serif; }
h1 { color: #003366; font-weight: 700; margin-bottom: 40px; text-align: center; }
h3 { color: #0056b3; font-weight: 600; border-bottom: 2px solid #0056b3; padding-bottom: 10px; margin-bottom: 20px; }
.card { background-color: #fff; border-radius: 15px; box-shadow: 0px 6px 15px rgba(0,0,0,0.1); transition: all 0.3s ease; }
.card:hover { transform: translateY(-5px); box-shadow: 0px 10px 20px rgba(0,0,0,0.2); }
.table { background-color: #fff; border-radius: 15px; overflow: hidden; }
.table th { background-color: #0056b3; color: #fff; padding: 15px; text-transform: uppercase; }
.table td { padding: 15px; text-align: center; }
</style>
</head>
<body>
<div class="container mt-5">
    <h1>User Details</h1>
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="card-title"><?php echo htmlspecialchars($user_details['first_name'] . ' ' . $user_details['last_name']); ?></h3>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_details['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user_details['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user_details['address_line1']) . ', ' .
                    htmlspecialchars($user_details['address_line2']) . ', ' .
                    htmlspecialchars($user_details['city']) . ', ' .
                    htmlspecialchars($user_details['state']) . ', ' .
                    htmlspecialchars($user_details['postal_code']) . ', ' .
                    htmlspecialchars($user_details['country']); ?></p>
            <p><img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Picture" style="max-width: 200px; border-radius: 10px;"></p>
        </div>
    </div>

    <h3>User Orders</h3>
    <?php if (count($orders) > 0): ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Bike Name</th>
                    <th>Type</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Payment Method</th>
                    <th>Payment Status</th>
                    <th>Status Updated At</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                    <td><?php echo htmlspecialchars($order['bike_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['bike_type']); ?></td>
                    <td><?php echo htmlspecialchars($order['bike_brand']); ?></td>
                    <td>Rs.<?php echo htmlspecialchars($order['bike_price']); ?></td>
                    <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                    <td>Rs.<?php echo htmlspecialchars($order['total_price']); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                    <td><?php echo htmlspecialchars($order['payment_status']); ?></td>
                    <td><?php echo htmlspecialchars($order['status_updated_at']); ?></td>
                    <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">No orders found for this user.</div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
