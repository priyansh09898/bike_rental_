<?php
session_start();
include 'config.php';

if (!isset($_SESSION['rented_bike_id'])) {
    echo "No bike selected for rent.";
    exit;
}

$bikeId = $_SESSION['rented_bike_id'];
$sql = "SELECT * FROM bikes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $bikeId);
$stmt->execute();
$result = $stmt->get_result();
$bike = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rent Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <?php if ($bike): ?>
            <div class="alert alert-success">
                <h4 class="alert-heading">Bike Rented Successfully!</h4>
                <p>You have rented <strong><?php echo htmlspecialchars($bike['name']); ?></strong> (<?php echo htmlspecialchars($bike['brand']); ?>).</p>
                <hr>
                <p class="mb-0">We’ll contact you with the pickup/delivery details soon.</p>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Bike not found.</div>
        <?php endif; ?>
        <a href="bike_Details_Page.php" class="btn btn-primary mt-3">Back to Bikes</a>
    </div>
</body>
</html>
