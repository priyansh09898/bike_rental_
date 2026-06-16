<?php
session_start();
include 'config.php';

$adminName = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";

// Fetch Stats
$sql = "SELECT COUNT(*) AS total_users FROM users";
$result = $conn->query($sql);
$totalUsers = $result->fetch_assoc()['total_users'];

$sql = "SELECT COUNT(*) AS total_orders FROM orders";
$result = $conn->query($sql);
$totalOrders = $result->fetch_assoc()['total_orders'];

$sql = "SELECT COUNT(*) AS total_bikes FROM bikes";
$result = $conn->query($sql);
$totalBikes = $result->fetch_assoc()['total_bikes'];

// ✅ Add this for total reviews
$sql = "SELECT COUNT(*) AS total_reviews FROM reviews";
$result = $conn->query($sql);
$totalReviews = $result ? $result->fetch_assoc()['total_reviews'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #f0f4f8, #ffffff);
      font-family: "Segoe UI", sans-serif;
    }
    .dashboard-header {
      background: linear-gradient(135deg, #007bff, #6610f2);
      color: #fff;
      padding: 40px 20px;
      border-radius: 12px;
      text-align: center;
      margin-bottom: 40px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
    }
    .dashboard-card {
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px;
      text-align: center;
      background: #fff;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .dashboard-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }
    .dashboard-card i { font-size: 3rem; margin-bottom: 15px; }
    .dashboard-card h3 { font-size: 1.6rem; font-weight: 600; margin-bottom: 10px; }
    .dashboard-card p { font-size: 1.4rem; color: #495057; font-weight: bold; }
    .dashboard-card .btn {
      margin-top: 15px;
      border-radius: 30px;
      padding: 8px 20px;
      font-size: 0.95rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      transition: background .3s;
    }
    .card-users i { color: #007bff; }
    .card-orders i { color: #fd7e14; }
    .card-bikes i { color: #28a745; }
    .card-offers i { color: #6f42c1; }
    .card-users .btn { background: #007bff; color: #fff; }
    .card-orders .btn { background: #fd7e14; color: #fff; }
    .card-bikes .btn { background: #28a745; color: #fff; }
    .card-offers .btn { background: #6f42c1; color: #fff; }
    .card-users .btn:hover { background: #0056b3; }
    .card-orders .btn:hover { background: #c85d0e; }
    .card-bikes .btn:hover { background: #1e7e34; }
    .card-offers .btn:hover { background: #522888; }
  </style>
</head>
<body>
  <?php include 'admin_navbar.php'; ?>

  <div class="container mt-5">
    <!-- Header -->
    <div class="dashboard-header">
      <h1>Welcome, <?php echo htmlspecialchars($adminName); ?> 👋</h1>
    </div>

    <!-- Cards -->
    <div class="row g-4">
      <!-- Users -->
      <div class="col-md-3 col-sm-6">
        <div class="dashboard-card card-users">
          <i class="fas fa-users"></i>
          <h3>Total Users</h3>
          <p><?php echo number_format($totalUsers); ?></p>
          <a href="admin_manage_user.php" class="btn">Manage Users</a>
        </div>
      </div>
      <!-- Orders -->
      <div class="col-md-3 col-sm-6">
        <div class="dashboard-card card-orders">
          <i class="fas fa-box"></i>
          <h3>Total Orders</h3>
          <p><?php echo number_format($totalOrders); ?></p>
          <a href="admin_manage_orders.php" class="btn">Manage Orders</a>
        </div>
      </div>
      <!-- Bikes -->
      <div class="col-md-3 col-sm-6">
        <div class="dashboard-card card-bikes">
          <i class="fas fa-bicycle"></i>
          <h3>Total Bikes</h3>
          <p><?php echo number_format($totalBikes); ?></p>
          <a href="admin_bike_data.php" class="btn">Manage Bikes</a>
        </div>
      </div>
      <!-- Reviews -->
      <div class="col-md-3 col-sm-6">
        <div class="dashboard-card card-offers">
          <i class="fas fa-star"></i>
          <h3>Reviews</h3>
          <p><?php echo number_format($totalReviews); ?> Reviews</p>
          <a href="admin_rating_reviews.php" class="btn">Manage Reviews</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Offers -->
<!-- Offers -->
<div class="col-md-3 col-sm-6">
  <div class="dashboard-card card-offers">
    <i class="fas fa-tags"></i>
    <h3>Offers & Discounts</h3>
    <?php
    $sql = "SELECT COUNT(*) AS total_offers FROM offers";
    $result = $conn->query($sql);
    $totalOffers = $result ? $result->fetch_assoc()['total_offers'] : 0;
    ?>
    <p><?php echo number_format($totalOffers); ?> Active</p>
    <a href="admin_offers.php" class="btn">Manage Offers</a>
  </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
