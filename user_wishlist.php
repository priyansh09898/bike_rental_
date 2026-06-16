<?php
// Start output buffering
ob_start();
session_start();
include 'config.php'; // Include your database connection file
include 'user_navbar.php'; // Include your navbar

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Handle remove item from wishlist
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['remove'])) {
    $wishlistId = intval($_POST['wishlist_id']);
    $sql = "DELETE FROM wishlist WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $wishlistId);
    $stmt->execute();
    $stmt->close();
    header("Location: user_wishlist.php");
    exit;
}

// Fetch wishlist items for the logged-in user
$sql = "SELECT w.id AS wishlist_id, b.id AS bike_id, b.name, b.type, b.price, b.image, b.brand, b.stock
        FROM wishlist w
        JOIN bikes b ON w.bike_id = b.id
        WHERE w.user_id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$wishlistItems = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css"> <!-- Your common stylesheet -->
    <style>
        /* Common styles for consistency */
        body {
            padding-top: 25px; /* Adjust this value based on the height of your fixed navbar */
            background-color: #f8f9fa; /* Light background for the page */
        }
        .container {
            margin-top: 20px;
        }
        .wishlist-card {
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            transition: transform 0.3s ease;
        }
        .wishlist-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .wishlist-image {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .wishlist-image:hover {
            transform: scale(1.1);
        }
        .card-body {
            text-align: center;
        }
        .btn-danger {
            background-color: #dc3545; /* Bootstrap danger color */
            border: none;
            border-radius: 30px; /* Consistent with other buttons */
            padding: 10px 20px;
            color: white;
            font-size: 0.875rem;
            transition: background-color 0.3s ease;
        }
        .btn-danger:hover {
            background-color: #c82333; /* Darker red on hover */
        }
        .btn-cart {
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 0.875rem;
            background: linear-gradient(135deg, #007bff, #00d4ff);
            color: white;
            border: none;
        }
        .btn-cart:hover {
            background: linear-gradient(135deg, #0056b3, #00aaff);
        }
        .modal-content {
            border: none;
            border-radius: 8px;
        }
        .modal-header {
            background-color: #007bff;
            color: white;
        }
        .modal-body {
            padding: 20px;
        }
        .modal-footer {
            border-top: none;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Your Wishlist</h2>
    <hr>
    <div class="row">
        <?php if (count($wishlistItems) > 0): ?>
            <?php foreach ($wishlistItems as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card wishlist-card">
                        <div class="overflow-hidden">
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="card-img-top wishlist-image" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p class="card-text fw-bold text-danger">
                                <i class="fas fa-tag me-1"></i> Rs.<?php echo htmlspecialchars($item['price']); ?>
                            </p>
                            <p class="card-text">
                                <strong>Type:</strong> <?php echo htmlspecialchars($item['type']); ?><br>
                                <strong>Brand:</strong> <?php echo htmlspecialchars($item['brand']); ?><br>
                                <strong>Availability:</strong> 
                                <?php echo $item['stock'] ? 
                                    '<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> In Stock</span>' : 
                                    '<span class="text-danger fw-bold"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
                            </p>
                            <form action="user_wishlist.php" method="post" class="d-inline-block">
                                <input type="hidden" name="wishlist_id" value="<?php echo htmlspecialchars($item['wishlist_id']); ?>">
                                <button type="submit" name="remove" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                            <form action="user_add_to_cart.php" method="post" class="d-inline-block">
                                <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($item['bike_id']); ?>">
                                <button type="submit" class="btn btn-cart btn-sm"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                            </form>
                            <button type="button" class="btn btn-cart btn-sm" data-bs-toggle="modal" data-bs-target="#bikeDetailsModal<?php echo $item['bike_id']; ?>">
                                <i class="fas fa-info-circle me-2"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bike Details Modal -->
                <div class="modal fade" id="bikeDetailsModal<?php echo $item['bike_id']; ?>" tabindex="-1" aria-labelledby="bikeDetailsLabel<?php echo $item['bike_id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="bikeDetailsLabel<?php echo $item['bike_id']; ?>">
                                    <i class="fas fa-bicycle me-2"></i> 
                                    <?php echo htmlspecialchars($item['name']); ?> Details
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php
                                // Fetch bike details
                                $bikeId = intval($item['bike_id']);
                                $sqlDetails = "SELECT * FROM bikes WHERE id = ?";
                                $stmtDetails = $conn->prepare($sqlDetails);
                                $stmtDetails->bind_param("i", $bikeId);
                                $stmtDetails->execute();
                                $bikeDetails = $stmtDetails->get_result()->fetch_assoc();
                                $stmtDetails->close();
                                ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="uploads/<?php echo htmlspecialchars($bikeDetails['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($bikeDetails['name']); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <h4><?php echo htmlspecialchars($bikeDetails['name']); ?></h4>
                                        <p class="fw-bold text-danger">
                                            <i class="fas fa-tag me-1"></i> Rs.<?php echo htmlspecialchars($bikeDetails['price']); ?>
                                        </p>
                                        <p>
                                            <strong>Type:</strong> <?php echo htmlspecialchars($bikeDetails['type']); ?><br>
                                            <strong>Brand:</strong> <?php echo htmlspecialchars($bikeDetails['brand']); ?><br>
                                            <strong>Availability:</strong> 
                                            <?php echo $bikeDetails['stock'] ? 
                                                '<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> In Stock</span>' : 
                                                '<span class="text-danger fw-bold"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
                                        </p>
                                        <p>
                                            <strong>Description:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($bikeDetails['description'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <form action="user_add_to_cart.php" method="post" class="d-inline-block">
                                    <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($bikeDetails['id']); ?>">
                                    <button type="submit" class="btn btn-cart"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Your wishlist is empty. Add some items to see them here.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
