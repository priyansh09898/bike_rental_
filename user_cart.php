<?php
session_start();
ob_start(); // Start output buffering

include 'config.php'; // Include your database connection file
include 'user_navbar.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch cart items for the logged-in user
$sql = "SELECT c.id AS cart_id, b.id AS bike_id, b.name, b.price, b.image, c.quantity
        FROM cart c
        JOIN bikes b ON c.bike_id = b.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$cartItems = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Calculate total price
$totalPrice = 0;
foreach ($cartItems as $item) {
    $totalPrice += $item['price'] * $item['quantity'];
}

// Handle remove item from cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove'])) {
    $cartId = intval($_POST['cart_id']);
    $sql = "DELETE FROM cart WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cartId);
    $stmt->execute();
    $stmt->close();
    header("Location: user_cart.php");
    exit;
}

// Handle update quantity
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $cartId = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    $sql = "UPDATE cart SET quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $quantity, $cartId);
    $stmt->execute();
    $stmt->close();
    header("Location: user_cart.php");
    exit;
}
ob_end_flush(); // End output buffering and send output
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 25px;
            background-color: #f0f4f8;
        }
        .navbar {
            background-color: #007bff;
        }
        .navbar a {
            color: white !important;
        }
        .cart-card {
            margin-bottom: 20px;
            transition: transform 0.2s;
            border: 1px solid #dee2e6;
        }
        .cart-card:hover {
            transform: scale(1.05);
        }
        .cart-image {
            height: 200px;
            object-fit: cover;
        }
        .btn-cart {
            background-color: #007bff;
            color: white;
            border: none;
        }
        .btn-cart:hover {
            background-color: #0056b3;
        }
        .summary-section {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 250px;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 10;
        }
        .summary-section h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #007bff;
        }
        .summary-section .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .summary-section .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .container-relative {
            position: relative;
            padding-bottom: 100px;
        }
        .modal-content {
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .modal-header {
            background-color: #007bff;
            color: white;
        }
        .modal-footer {
            background-color: #f8f9fa;
        }
        /* Table styling */
        .table {
            background-color: #f8f9fa;
            color: #000;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        .table-primary {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container mt-5 container-relative">
        <h2>Your Cart</h2>
        <div class="row">
            <?php if (count($cartItems) > 0): ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card cart-card">
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top cart-image" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="card-text">Rs.<?php echo htmlspecialchars($item['price']); ?></p>
                                <p class="card-text">Quantity: 
                                    <form action="user_cart.php" method="post" style="display: inline-block;">
                                        <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($item['cart_id']); ?>">
                                        <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" style="width: 80px;">
                                        <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                                    </form>
                                </p>
                                <p class="card-text">Total: Rs.<?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></p>
                                <form action="user_cart.php" method="post" style="display: inline-block;">
                                    <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($item['cart_id']); ?>">
                                    <button type="submit" name="remove" class="btn btn-danger btn-sm">Remove</button>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                        Proceed to Checkout
                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkoutModalLabel">Checkout Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4>Cart Items</h4>
                    <?php if (count($cartItems) > 0): ?>
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>Bike Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td>Rs.<?php echo htmlspecialchars($item['price']); ?></td>
                                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                        <td>Rs.<?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <hr>
                        <h5>Total Price: Rs.<?php echo $totalPrice; ?></h5>
                    <?php else: ?>
                        <p>Your cart is empty.</p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="user_checkout.php" class="btn btn-success">Proceed to Final Checkout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
