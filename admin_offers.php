<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_name'])) {
  header("Location: admin_login.php");
  exit();
}

// Handle Add Offer
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_offer'])) {
  $title = $_POST['title'];
  $desc = $_POST['description'];
  $discount = $_POST['discount'];
  $from = $_POST['valid_from'];
  $to = $_POST['valid_to'];

  $stmt = $conn->prepare("INSERT INTO offers (offer_title, offer_description, discount_percent, valid_from, valid_to) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssiss", $title, $desc, $discount, $from, $to);
  $stmt->execute();
  $stmt->close();

  header("Location: admin_offers.php");
  exit();
}

// Fetch Offers
$offers = $conn->query("SELECT * FROM offers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Offers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .btn { border-radius: 30px; }
  </style>
</head>
<body>
  <?php include 'admin_navbar.php'; ?>
  <div class="container mt-5">
    <h2 class="text-center mb-4">🎁 Manage Offers & Discounts</h2>

    <!-- Add Offer Form -->
    <div class="card p-4 mb-4">
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <input type="text" name="title" class="form-control" placeholder="Offer Title" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="discount" class="form-control" placeholder="Discount (%)" required>
          </div>
          <div class="col-md-2">
            <input type="date" name="valid_from" class="form-control" required>
          </div>
          <div class="col-md-2">
            <input type="date" name="valid_to" class="form-control" required>
          </div>
          <div class="col-md-12">
            <textarea name="description" class="form-control" placeholder="Offer Description" required></textarea>
          </div>
          <div class="col-md-12 text-center">
            <button type="submit" name="add_offer" class="btn btn-primary px-4">Add Offer</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Offer List -->
    <div class="row">
      <?php while ($row = $offers->fetch_assoc()) { ?>
        <div class="col-md-4 mb-4">
          <div class="card p-3">
            <h5><?php echo htmlspecialchars($row['offer_title']); ?> (<?php echo $row['discount_percent']; ?>%)</h5>
            <p><?php echo htmlspecialchars($row['offer_description']); ?></p>
            <p><strong>Valid:</strong> <?php echo $row['valid_from']; ?> → <?php echo $row['valid_to']; ?></p>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>
