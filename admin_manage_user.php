<?php
ob_start();
session_start();
include 'config.php'; 

// Ensure database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Fetch users based on search query
$sql = "SELECT id, username, email, first_name, last_name, phone, address_line1, address_line2, city, state, postal_code, country 
        FROM users 
        WHERE username LIKE '%$search%'";
$result = $conn->query($sql);

if ($result) {
    $users = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "Error fetching users: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e0f7fa, #ffffff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin-top: 5rem;
    }
    h1 {
      font-weight: 700;
      color: #003366;
      text-align: center;
      margin-bottom: 40px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    .search-container {
      margin-bottom: 30px;
      position: relative;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }
    .search-bar {
      border-radius: 30px;
      padding: 12px 20px;
      transition: all 0.3s ease;
    }
    .search-bar:focus {
      box-shadow: 0 0 15px rgba(0,123,255,0.4);
      width: 100%;
    }
    .search-button {
      position: absolute;
      right: 5px;
      top: 5px;
      border-radius: 50%;
      border: none;
      background-color: #007bff;
      color: #fff;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: 0.3s ease;
    }
    .search-button:hover {
      background-color: #0056b3;
      transform: scale(1.1);
    }
    .card {
      border-radius: 15px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0px 12px 25px rgba(0,0,0,0.2);
    }
    .card-title {
      color: #007bff;
      font-weight: 600;
    }
    .toggle-address {
      cursor: pointer;
      color: #0056b3;
      font-size: 14px;
      margin-top: 5px;
      display: inline-block;
    }
    .hidden-address {
      display: none;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>
  <?php include 'admin_navbar.php'; ?>

  <div class="container card-container">
    <h1>Manage Users</h1>

    <!-- Enhanced Search Bar -->
    <div class="search-container">
      <input type="text" id="liveSearch" class="form-control search-bar" placeholder="🔍 Live search by username...">
      <button class="search-button"><i class="fas fa-search"></i></button>
    </div>

    <!-- Display Users -->
    <h3 class="text-center mb-4">Current Users</h3>
    <div class="row" id="userList">
      <?php if (empty($users)): ?>
        <p class="text-center">No users found.</p>
      <?php else: ?>
        <?php foreach ($users as $user): ?>
          <div class="col-md-4 mb-4 user-card" data-username="<?php echo strtolower(htmlspecialchars($user['username'])); ?>">
            <div class="card h-100">
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($user['username']); ?></h5>
                <p class="card-text"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                <p class="card-text"><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['first_name']) . ' ' . htmlspecialchars($user['last_name']); ?></p>
                <p class="card-text"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone']); ?></p>

                <!-- Collapsible Address -->
                <span class="toggle-address">📍 Show Address</span>
                <p class="hidden-address">
                  <?php echo htmlspecialchars($user['address_line1']) . ', ' . htmlspecialchars($user['address_line2']) . ', ' . htmlspecialchars($user['city']) . ', ' . htmlspecialchars($user['state']) . ', ' . htmlspecialchars($user['postal_code']) . ', ' . htmlspecialchars($user['country']); ?>
                </p>

                <a href="admin_user_details.php?id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary btn-sm mt-3">
                  <i class="fas fa-eye"></i> View Details
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // ✅ Live Search Filter
    document.getElementById('liveSearch').addEventListener('keyup', function () {
      let filter = this.value.toLowerCase();
      document.querySelectorAll('.user-card').forEach(card => {
        let username = card.getAttribute('data-username');
        card.style.display = username.includes(filter) ? '' : 'none';
      });
    });

    // ✅ Toggle Address Show/Hide
    document.querySelectorAll('.toggle-address').forEach(toggle => {
      toggle.addEventListener('click', function () {
        let address = this.nextElementSibling;
        if (address.style.display === "block") {
          address.style.display = "none";
          this.textContent = "📍 Show Address";
        } else {
          address.style.display = "block";
          this.textContent = "📍 Hide Address";
        }
      });
    });
  </script>
</body>
</html>

<?php
ob_end_flush();
?>
