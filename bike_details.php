<?php
include 'config.php';
$id = $_GET['id'];
$bike = $conn->query("SELECT * FROM bikes WHERE id=$id")->fetch_assoc();

// Fetch valid offers
$today = date('Y-m-d');
$offers = $conn->query("SELECT * FROM offers WHERE valid_from <= '$today' AND valid_to >= '$today'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $bike['name']; ?> - Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include 'user_navbar.php'; ?>

  <div class="container mt-5">
    <div class="card p-4">
      <h2><?php echo htmlspecialchars($bike['name']); ?></h2>
      <p><?php echo htmlspecialchars($bike['description']); ?></p>
      <p><strong>Price:</strong> ₹<?php echo number_format($bike['price']); ?></p>

      <hr>
      <h4 class="text-success">🔥 Available Offers</h4>
      <?php if ($offers->num_rows > 0): ?>
        <ul>
          <?php while ($offer = $offers->fetch_assoc()): ?>
            <li>
              <strong><?php echo htmlspecialchars($offer['offer_title']); ?>:</strong>
              <?php echo htmlspecialchars($offer['offer_description']); ?> 
              (<b><?php echo $offer['discount_percent']; ?>%</b> off)
            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p class="text-muted">No active offers currently.</p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
