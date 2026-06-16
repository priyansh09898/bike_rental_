<?php
ob_start(); // ✅ Prevents "headers already sent" issues
session_start();
include 'config.php';

// Check login before including navbar (to avoid header issues)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT first_name, last_name, profile_picture FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Search bikes
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM bikes WHERE brand LIKE ?";
$searchTerm = "%$search%";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
$bikes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

ob_end_flush(); // ✅ Output starts after all header logic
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
    body {
      background: linear-gradient(135deg, #f0f7ff, #eaf3ff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding-top: 70px; /* space for fixed navbar */
    }
    .profile-card {
      background: #fff; 
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      text-align: center;
      margin-bottom: 40px;
    }
    .profile-card img {
      border-radius: 50%;
      border: 4px solid #007bff;
      width: 130px;
      height: 130px;
      object-fit: cover;
    }
    .profile-card h2 {
      margin-top: 15px;
      font-weight: 700;
      color: #007bff;
    }
    .search-container {
      text-align: center;
      margin-bottom: 40px;
    }
    .search-bar {
      border-radius: 50px;
      padding: 12px 25px;
      width: 60%;
      max-width: 500px;
      border: none;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      transition: 0.3s ease;
    }
    .search-bar:focus {
      outline: none;
      box-shadow: 0 0 12px rgba(0,123,255,0.6);
    }
    .search-button {
      margin-left: -60px;
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 12px 20px;
      cursor: pointer;
      transition: 0.3s;
    }
    .search-button:hover {
      background: linear-gradient(135deg, #0056b3, #0096d6);
    }
    .card {
      border: none;
      border-radius: 20px;
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(12px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }
    .card img {
      border-radius: 20px 20px 0 0;
      height: 230px;
      object-fit: cover;
    }
    .card-title {
      font-weight: 700;
      color: #007bff;
    }
    .price-tag {
      font-size: 1.3rem;
      font-weight: 700;
      color: #ff4757;
    }
    .btn-gradient {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      border: none;
      color: #fff;
      border-radius: 30px;
      padding: 10px 20px;
      transition: 0.3s;
    }
    .btn-gradient:hover {
      background: linear-gradient(135deg, #0056b3, #0096d6);
      transform: translateY(-2px);
    }
    .modal-header {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: #fff;
      border-radius: 15px 15px 0 0;
    }
    .modal-content {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>

<!-- ✅ Navbar included AFTER session + header logic -->
<?php include 'user_navbar.php'; ?>

<div class="container mt-5">
  <!-- Profile -->
  <div class="profile-card mx-auto col-md-6">
    <img src="<?php echo $user['profile_picture'] ? htmlspecialchars($user['profile_picture']) : 'default-profile.png'; ?>" alt="Profile">
    <h2><?php echo htmlspecialchars($user['first_name'])." ".htmlspecialchars($user['last_name']); ?></h2>
  </div>

  <!-- Search -->
  <div class="search-container">
    <form action="user_dashboard.php" method="get">
      <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search bikes by brand..." class="search-bar">
      <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <!-- Bikes -->
  <div class="row">
    <?php foreach($bikes as $bike): ?>
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" alt="Bike">
        <div class="card-body text-center">
          <h5 class="card-title text-uppercase"><?php echo htmlspecialchars($bike['name']); ?></h5>
          <p><i class="fas fa-industry text-primary me-2"></i> <strong><?php echo htmlspecialchars($bike['brand']); ?></strong></p>
          <p><i class="fas fa-bicycle text-primary me-2"></i> <?php echo htmlspecialchars($bike['type']); ?></p>
          <p class="price-tag"><i class="fas fa-tag me-1"></i> Rs.<?php echo htmlspecialchars($bike['price']); ?></p>
          <p>
            <?php echo $bike['stock'] 
              ? '<span class="text-success"><i class="fas fa-check-circle"></i> In Stock</span>' 
              : '<span class="text-danger"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
          </p>
          <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#bikeModal<?php echo $bike['id']; ?>"><i class="fas fa-info-circle me-2"></i>Details</button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="bikeModal<?php echo $bike['id']; ?>" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5><i class="fas fa-bicycle me-2"></i><?php echo htmlspecialchars($bike['name']); ?></h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row">
            <div class="col-md-6">
              <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" class="img-fluid rounded shadow-sm">
            </div>
            <div class="col-md-6">
              <h5 class="text-primary fw-bold"><?php echo htmlspecialchars($bike['name']); ?></h5>
              <p><strong>Brand:</strong> <?php echo htmlspecialchars($bike['brand']); ?></p>
              <p><strong>Type:</strong> <?php echo htmlspecialchars($bike['type']); ?></p>
              <p class="price-tag">Rs.<?php echo htmlspecialchars($bike['price']); ?></p>
              <p><strong>Description:</strong> <?php echo htmlspecialchars($bike['description']); ?></p>
              <p><?php echo $bike['stock'] 
                ? '<span class="text-success"><i class="fas fa-check-circle"></i> In Stock</span>' 
                : '<span class="text-danger"><i class="fas fa-times-circle"></i> Out of Stock</span>'; ?>
              </p>
            </div>
          </div>
          <div class="modal-footer">
            <form action="user_manage_actions.php" method="post" class="d-inline">
              <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($bike['id']); ?>">
              <button type="submit" name="add_to_cart" class="btn btn-gradient"><i class="fas fa-cart-plus me-1"></i> Cart</button>
              <button type="submit" name="add_to_wishlist" class="btn btn-outline-primary"><i class="fas fa-heart me-1"></i> Wishlist</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
