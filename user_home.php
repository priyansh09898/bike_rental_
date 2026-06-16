<?php
session_start();
include 'config.php'; // Include your database connection fil
include 'user_navbar.php'; // Include your navbar

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch user data
$sql = "SELECT first_name, last_name, profile_picture FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Fetch bike data with search filter
$sql = "SELECT * FROM bikes WHERE brand LIKE ?";

$searchTerm = "%$search%";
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
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Global Styles */
        body {
            background-color: #f8f9fa;
        }
        h3 {
    color: #0056b3;
    font-weight: 600;
    border-bottom: 2px solid #0056b3;
    padding-bottom: 10px;
    margin-bottom: 20px;
}


        /* Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card img {
            border-radius: 15px 15px 0 0;
            transition: transform 0.3s ease-in-out;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .card-title {
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #007bff;
        }

        .card-text {
            font-size: 1rem;
            color: #6c757d;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        /* Button Styles */
        .btn-custom {
            background-color: #007bff;
            color: white;
            border-radius: 25px;
            padding: 10px 20px;
            transition: background-color 0.3s;
        }

        .btn-custom:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 91, 187, 0.5);
        }

        .btn-outline-primary, .btn-outline-secondary {
            border-radius: 30px;
            padding: 10px 20px;
            transition: all 0.3s ease-in-out;
        }

        .btn-outline-primary:hover, .btn-outline-secondary:hover {
            background-color: #007bff;
            color: white;
        }

        .btn-gradient:hover {
            background: linear-gradient(135deg, #00d4ff, #007bff);
            box-shadow: 0 4px 8px rgba(0, 91, 187, 0.5);
            transform: translateY(-2px);
        }

        /* Profile Section */
        .profile-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-info img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .profile-info h2 {
            margin-top: 15px;
            color: #007bff;
        }

       

   

        /* Availability Icons */
        .text-success .fa-check-circle {
            color: #28a745;
        }

        .text-danger .fa-times-circle {
            color: #dc3545;
        }

        /* Modal Styles */
        .modal-header {
            background-color: #007bff;
            color: white;
            border-bottom: none;
        }

        .modal-header h5 {
            font-size: 1.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .modal-body p {
            font-size: 1rem;
            color: #6c757d;
        }

        .modal-body h5 {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .img-fluid {
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .img-fluid:hover {
            transform: scale(1.05);
        }

        /* Enhanced Search Bar Styles */
        .search-container {
            margin-bottom: 30px;
            position: relative;
        }

        .search-bar {
            border-radius: 25px;
            padding: 10px 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .search-button {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            border-radius: 25px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            padding: 10px 20px;
        }

        .search-button:hover {
            background-color: #0056b3;
        }

        /* Spacing Utilities */
        .mb-1, .mb-2, .mb-3 {
            margin-bottom: 1.25rem;
        }

        .d-flex {
            display: flex;
            align-items: center;
        }

        /* Footer Button Alignment */
        .modal-footer {
            justify-content: flex-end;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <div class="profile-info">
            <?php if ($user['profile_picture']): ?>
                <img src="<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile Picture" style="width: 100px; height: auto; margin-top: 10px;">
            <?php else: ?>
                <img src="default-profile.png" alt="Default Profile Picture"> <!-- Optional default image -->
            <?php endif; ?>
            <h2><?php echo htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']); ?></h2>
        </div>

        <!-- Enhanced Search Bar -->
        <div class="search-container">
            <form action="user_dashboard.php" method="get" class="d-flex">
                <input type="text" class="form-control search-bar" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by brand...">
                <button class="btn search-button" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <h3 class="text-center mb-4">Available Bikes</h3>
        <div class="row">
            <?php foreach ($bikes as $bike): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        <div class="overflow-hidden position-relative">
                            <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" alt="Bike Image" class="card-img-top img-fluid" style="height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary fw-bold text-uppercase"><?php echo htmlspecialchars($bike['name']); ?></h5>
                            <p class="card-text d-flex justify-content-center align-items-center mb-1">
                                <i class="fas fa-industry me-2 text-primary"></i>
                                <span class="fw-semibold">Brand:</span>
                                <span class="fw-light ms-2"><?php echo htmlspecialchars($bike['brand']); ?></span>
                            </p>
                            <p class="card-text d-flex justify-content-center align-items-center mb-1">
                                <i class="fas fa-bicycle me-2 text-primary"></i>
                                <span class="fw-semibold">Type:</span>
                                <span class="fw-light ms-2"><?php echo htmlspecialchars($bike['type']); ?></span>
                            </p>
                            <p class="card-text fw-bold text-danger mb-1" style="font-size: 1.25rem;">
                                <i class="fas fa-tag me-1"></i> Price: Rs.<?php echo htmlspecialchars($bike['price']); ?>
                            </p>
                            
                            <p class="card-text mb-3">
                                <strong class="d-flex justify-content-center align-items-center">
                                    <i class="fas fa-warehouse me-2"></i>
                                    Availability:
                                    <?php echo $bike['stock'] ? 
                                        '<span class="text-success fw-bold ms-2"><i class="fas fa-check-circle"></i> In Stock</span>' : 
                                        '<span class="text-danger fw-bold ms-2"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
                                </strong>
                            </p>
                            <button type="button" class="btn btn-gradient mb-2 px-4 py-2" data-bs-toggle="modal" data-bs-target="#bikeDetailsModal<?php echo $bike['id']; ?>" style="background: linear-gradient(135deg, #007bff, #00d4ff); color: white; border-radius: 30px;">
                                <i class="fas fa-info-circle me-2"></i> View Details
                            </button>
                            <form action="user_manage_actions.php" method="post" class="d-inline-block">
                                <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($bike['id']); ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-outline-primary shadow-sm mb-2" style="border-radius: 30px; padding: 10px 20px;">
                                    <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                </button>
                                <button type="submit" name="add_to_wishlist" class="btn btn-outline-secondary shadow-sm mb-2" style="border-radius: 30px; padding: 10px 20px;">
                                    <i class="fas fa-heart me-1"></i> Add to Wishlist
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Bike Details Modal -->
                <div class="modal fade" id="bikeDetailsModal<?php echo $bike['id']; ?>" tabindex="-1" aria-labelledby="bikeDetailsLabel<?php echo $bike['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="bikeDetailsLabel<?php echo $bike['id']; ?>">
                                    <i class="fas fa-bicycle me-2"></i> 
                                    <?php echo htmlspecialchars($bike['name']); ?> Details
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- Left Column: Image -->
                                    <div class="col-md-6">
                                        <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" alt="Bike Image" class="img-fluid rounded shadow-lg mb-3">
                                    </div>

                                    <!-- Right Column: Details -->
                                    <div class="col-md-6">
                                        <h5 class="fw-bold text-primary text-uppercase mb-3"><?php echo htmlspecialchars($bike['name']); ?></h5>
                                        <p class="mb-2 d-flex align-items-center">
                                            <i class="fas fa-industry me-2 text-primary"></i>
                                            <strong>Brand:</strong> 
                                            <span class="ms-2"><?php echo htmlspecialchars($bike['brand']); ?></span>
                                        </p>
                                        <p class="mb-2 d-flex align-items-center">
                                            <i class="fas fa-tags me-2 text-primary"></i>
                                            <strong>Type:</strong>
                                            <span class="ms-2"><?php echo htmlspecialchars($bike['type']); ?></span>
                                        </p>
                                        <p class="mb-2 fw-bold d-flex align-items-center text-danger" style="font-size: 1.25rem;">
                                            <i class="fas fa-tag me-2"></i> 
                                            Price: Rs.<?php echo htmlspecialchars($bike['price']); ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong>Description:</strong>
                                            <span class="ms-1"><?php echo htmlspecialchars($bike['description']); ?></span>
                                        </p>
                                        
                                        <p class="mb-4 d-flex align-items-center">
                                            <i class="fas fa-warehouse me-2"></i>
                                            <strong>Availability:</strong>
                                            <?php echo $bike['stock'] ? 
                                                '<span class="text-success fw-bold ms-2"><i class="fas fa-check-circle"></i> In Stock</span>' : 
                                                '<span class="text-danger fw-bold ms-2"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                                <form action="user_manage_actions.php" method="post" class="d-inline">
                                    <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($bike['id']); ?>">
                                    <button type="submit" name="add_to_cart" class="btn btn-gradient me-2" style="background: linear-gradient(135deg, #007bff, #00d4ff); color: white; border-radius: 30px;">
                                        <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                    </button>
                                    <button type="submit" name="add_to_wishlist" class="btn btn-outline-primary" style="border-radius: 30px;">
                                        <i class="fas fa-heart me-1"></i> Add to Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
 