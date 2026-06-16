<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.html");
    exit;
}
include 'config.php';

$bike_id = $_GET['bike_id'];
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM bikes WHERE id = $bike_id");
$bike = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delivery Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3 class="mb-4">Delivery Address for <?php echo htmlspecialchars($bike['name']); ?></h3>
    <form action="payment.php" method="post">
        <input type="hidden" name="bike_id" value="<?php echo $bike_id; ?>">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Proceed to Payment</button>
    </form>
</body>
</html>
