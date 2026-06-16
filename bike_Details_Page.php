<?php
ob_start();
session_start();
include 'config.php';

// Fetch bike data with search filter
$searchTerm = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$sql = "SELECT * FROM bikes WHERE brand LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
$bikes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - Bike Rent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin:1.25rem; }
        h3 { padding-top: 5rem; color: #0056b3; font-weight: 600; border-bottom: 2px solid #0056b3; padding-bottom: 10px; margin-bottom: 20px; }
        .navbar { padding: 0.5rem 1rem; background: linear-gradient(90deg, rgba(0,0,0,1) 0%, rgba(0,123,255,1) 100%); box-shadow: 0 4px 6px rgba(0,0,0,0.2); }
        .navbar-brand { font-size: 1.8rem; font-weight: bold; color: #f8f9fa; }
        .navbar-nav .nav-link { font-size: 1.1rem; padding: 0.5rem 1.5rem; color: #f8f9fa; transition: color 0.3s, background-color 0.3s; }
        .navbar-nav .nav-link:hover { color: #ffdd57; background-color: rgba(0, 0, 0, 0.2); border-radius: 4px; }
        .card { border: none; border-radius: 15px; transition: all 0.3s ease-in-out; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
        .card img { border-radius: 15px 15px 0 0; transition: transform 0.3s ease-in-out; }
        .card:hover img { transform: scale(1.1); }
        .card-body { padding: 20px; text-align: center; }
        .card-title { font-size: 1.5rem; color: #007bff; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1); }
        .btn-outline-primary, .btn-outline-secondary { border-radius: 30px; padding: 10px 20px; transition: all 0.3s ease-in-out; }
        .btn-outline-primary:hover, .btn-outline-secondary:hover { background-color: #007bff; color: white; }
        .btn-gradient:hover { background: linear-gradient(135deg, #00d4ff, #007bff); box-shadow: 0 4px 8px rgba(0, 91, 187, 0.5); transform: translateY(-2px); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="images/AD1.png" alt="Adventure Drive Logo" style="height: 40px; margin-right: 10px;">
            BIKE RENTAL
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="contactus.html">Contact Us</a></li>
                <li class="nav-item"><a class="nav-link" href="bike_Details_Page.php">Our Bikes</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Log In</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="user_login.html">User Log In</a></li>
                        <li><a class="dropdown-item" href="admin_login.html">Admin Log In</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<h3 class="text-center mb-4">Available Bikes</h3>

<!-- Error Message Display -->
<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger text-center"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($bikes as $bike): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" class="card-img-top" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($bike['name']); ?></h5>
                    <p>Brand: <?php echo htmlspecialchars($bike['brand']); ?></p>
                    <p>Type: <?php echo htmlspecialchars($bike['type']); ?></p>
                    <p class="text-danger fw-bold">Price: Rs.<?php echo htmlspecialchars($bike['price']); ?></p>
                    <p>Availability: <?php echo $bike['stock'] ? '<span class="text-success">In Stock</span>' : '<span class="text-danger">Out of Stock</span>'; ?></p>
                    <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#bikeDetailsModal<?php echo $bike['id']; ?>">View Details</button>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="bikeDetailsModal<?php echo $bike['id']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><?php echo htmlspecialchars($bike['name']); ?> Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" class="img-fluid mb-3">
                        <p><strong>Brand:</strong> <?php echo htmlspecialchars($bike['brand']); ?></p>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($bike['type']); ?></p>
                        <p><strong>Price:</strong> Rs.<?php echo htmlspecialchars($bike['price']); ?></p>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars($bike['description']); ?></p>

                        <!-- Place Order Form -->
                        <form method="POST" action="place_order.php">
                            <input type="hidden" name="bike_id" value="<?php echo $bike['id']; ?>">
                            <input type="hidden" name="total" value="<?php echo $bike['price']; ?>">
                            <label>Delivery Address:</label>
                            <input type="text" name="address" class="form-control mb-2" required>
                            <button type="submit" class="btn btn-success">Rent This Bike</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

</body>
</html>
