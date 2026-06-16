<?php
session_start();
include 'config.php';
include 'admin_navbar.php';

// Fetch bikes data
$sql = "SELECT * FROM bikes";
$result = $conn->query($sql);
$bikes = $result->fetch_all(MYSQLI_ASSOC);

// Handle search query
$searchQuery = '';
if (isset($_GET['search'])) {
    $searchQuery = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM bikes WHERE name LIKE ? OR type LIKE ? OR brand LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeQuery = "%" . $searchQuery . "%";
    $stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    $bikes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Handle stock toggle
if (isset($_POST['toggle_stock']) && isset($_POST['bike_id'])) {
    $bikeId = intval($_POST['bike_id']);
    $currentStock = intval($_POST['current_stock']);
    $newStock = $currentStock ? 0 : 1; // Toggle stock value

    $stmt = $conn->prepare("UPDATE bikes SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $newStock, $bikeId);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'newStock' => $newStock]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Bikes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #ffffff);
      color: #333;
      margin-top: 5rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h1 {
      color: #0d47a1;
      font-weight: 700;
      margin-bottom: 40px;
      text-align: center;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
      animation: fadeInDown 1s ease-in-out;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card {
      background-color: #fff;
      border: none;
      border-radius: 15px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
      transition: transform .3s, box-shadow .3s;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 12px 25px rgba(0,0,0,0.2);
    }

    .card img {
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      height: 220px;
      object-fit: cover;
    }

    .search-container {
      margin-bottom: 30px;
      position: relative;
    }

    .search-bar {
      border-radius: 30px;
      padding: 12px 45px 12px 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border: 1px solid #ccc;
      transition: all .3s;
    }

    .search-bar:focus {
      outline: none;
      border-color: #2196f3;
      box-shadow: 0 0 10px rgba(33,150,243,0.4);
    }

    .search-button {
      position: absolute;
      right: 5px;
      top: 50%;
      transform: translateY(-50%);
      border-radius: 50%;
      border: none;
      background-color: #2196f3;
      color: white;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background .3s;
    }
    .search-button:hover {
      background-color: #0d47a1;
    }

    .btn-add {
      margin-bottom: 20px;
      border-radius: 30px;
      padding: 10px 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: background .3s;
    }
    .btn-add:hover {
      background-color: #28a745 !important;
    }

    .stock-badge {
      font-size: 0.9em;
      font-weight: bold;
      transition: background .3s, transform .2s;
    }

    .toggle-stock {
      cursor: pointer;
      color: white;
      border-radius: 20px;
      padding: 6px 14px;
      display: inline-block;
    }
    .stock-in { background-color: #28a745; }
    .stock-out { background-color: #dc3545; }

    .toggle-stock:active {
      transform: scale(0.95);
    }

    /* Toast Notification */
    .toast-message {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #323232;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.4s ease;
      z-index: 1000;
    }
    .toast-message.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>
<div class="container">
  <h1>Manage Bikes</h1>

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info">
      <?php
      echo $_SESSION['message'];
      unset($_SESSION['message']);
      ?>
    </div>
  <?php endif; ?>

  <!-- Add New Bike -->
  <a href="admin_add_bike.php" class="btn btn-success btn-add"><i class="fas fa-plus"></i> Add New Bike</a>

  <!-- Search Bar -->
  <div class="search-container">
    <form action="admin_bike_data.php" method="get" class="d-flex">
      <input type="text" class="form-control search-bar" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search by bike name, type, or brand...">
      <button class="search-button" type="submit"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <!-- Display Bikes -->
  <div class="row">
    <?php if (empty($bikes)): ?>
      <p class="text-center">No bikes found.</p>
    <?php else: ?>
      <?php foreach ($bikes as $bike): ?>
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="uploads/<?php echo htmlspecialchars($bike['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($bike['name']); ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($bike['name']); ?></h5>
              <p class="card-text"><strong>Type:</strong> <?php echo htmlspecialchars($bike['type']); ?></p>
              <p class="card-text"><strong>Brand:</strong> <?php echo htmlspecialchars($bike['brand']); ?></p>
              <p class="card-text"><strong>Price:</strong> Rs.<?php echo number_format($bike['price'], 2); ?></p>
              <p class="card-text"><strong>Description:</strong> <?php echo htmlspecialchars($bike['description']); ?></p>
              <p class="card-text">
                <strong>Stock:</strong>
                <span class="toggle-stock stock-badge <?php echo $bike['stock'] == 1 ? 'stock-in' : 'stock-out'; ?>"
                      data-id="<?php echo $bike['id']; ?>"
                      data-stock="<?php echo $bike['stock']; ?>">
                  <?php echo $bike['stock'] == 1 ? 'In Stock' : 'Out of Stock'; ?>
                </span>
              </p>
              <a href="admin_edit_bike_process.php?id=<?php echo $bike['id']; ?>" class="btn btn-primary btn-edit"><i class="fas fa-edit"></i> Edit</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Toast -->
<div id="toast" class="toast-message"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toast = document.getElementById("toast");

  function showToast(message) {
    toast.textContent = message;
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 3000);
  }

  document.querySelectorAll('.toggle-stock').forEach(button => {
    button.addEventListener('click', function () {
      const bikeId = this.getAttribute('data-id');
      const currentStock = this.getAttribute('data-stock');

      fetch('admin_bike_data.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `toggle_stock=1&bike_id=${bikeId}&current_stock=${currentStock}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          const newStock = data.newStock;
          this.setAttribute('data-stock', newStock);
          this.classList.toggle('stock-in', newStock == 1);
          this.classList.toggle('stock-out', newStock == 0);
          this.textContent = newStock == 1 ? 'In Stock' : 'Out of Stock';

          // Show toast notification
          showToast(`Stock updated: ${newStock == 1 ? 'In Stock' : 'Out of Stock'}`);
        }
      });
    });
  });
</script>
</body>
</html>
