<?php
session_start();
include 'config.php';

// Check admin session
if (!isset($_SESSION['admin_name'])) {
  header("Location: admin_login.php");
  exit();
}

// ADD OFFER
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

// EDIT OFFER
if (isset($_POST['edit_offer'])) {
  $id = $_POST['offer_id'];
  $title = $_POST['title'];
  $desc = $_POST['description'];
  $discount = $_POST['discount'];
  $from = $_POST['valid_from'];
  $to = $_POST['valid_to'];

  $stmt = $conn->prepare("UPDATE offers SET offer_title=?, offer_description=?, discount_percent=?, valid_from=?, valid_to=? WHERE id=?");
  $stmt->bind_param("ssissi", $title, $desc, $discount, $from, $to, $id);
  $stmt->execute();
  $stmt->close();

  header("Location: admin_offers.php");
  exit();
}

// DELETE OFFER
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $conn->query("DELETE FROM offers WHERE id = $id");
  header("Location: admin_offers.php");
  exit();
}

// FETCH ALL OFFERS
$offers = $conn->query("SELECT * FROM offers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Offers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .btn { border-radius: 30px; }
    .modal-content { border-radius: 15px; }
  </style>
</head>
<body>
  <?php include 'admin_navbar.php'; ?>
  <div class="container mt-5">
    <h2 class="text-center mb-4">🎁 Manage Offers & Discounts</h2>

    <!-- Add Offer -->
    <div class="card p-4 mb-4">
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Offer Title" required></div>
          <div class="col-md-2"><input type="number" name="discount" class="form-control" placeholder="Discount (%)" required></div>
          <div class="col-md-2"><input type="date" name="valid_from" class="form-control" required></div>
          <div class="col-md-2"><input type="date" name="valid_to" class="form-control" required></div>
          <div class="col-md-12"><textarea name="description" class="form-control" placeholder="Offer Description" required></textarea></div>
          <div class="col-md-12 text-center"><button type="submit" name="add_offer" class="btn btn-primary px-4">Add Offer</button></div>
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

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
              <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">Edit</button>
              <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this offer?');" class="btn btn-sm btn-danger">Delete</a>
            </div>
          </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="POST">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Offer</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="offer_id" value="<?php echo $row['id']; ?>">
                  <div class="mb-2"><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['offer_title']); ?>"></div>
                  <div class="mb-2"><input type="number" name="discount" class="form-control" value="<?php echo $row['discount_percent']; ?>"></div>
                  <div class="mb-2"><input type="date" name="valid_from" class="form-control" value="<?php echo $row['valid_from']; ?>"></div>
                  <div class="mb-2"><input type="date" name="valid_to" class="form-control" value="<?php echo $row['valid_to']; ?>"></div>
                  <div><textarea name="description" class="form-control"><?php echo htmlspecialchars($row['offer_description']); ?></textarea></div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="edit_offer" class="btn btn-success">Save Changes</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>
