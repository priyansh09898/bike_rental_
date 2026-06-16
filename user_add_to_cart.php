<?php
session_start();
require 'config.php'; // Include the database connection file

// Assuming you have a user login system and the user ID is stored in the session
if (!isset($_SESSION['user_id'])) {
    die("You need to log in to add items to your cart.");
}

$user_id = $_SESSION['user_id'];
$bike_id = $_POST['bike_id'];

// Insert bike into the cart
$query = "INSERT INTO cart (user_id, bike_id) VALUES (?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $bike_id);

if ($stmt->execute()) {
    echo "<script>
                alert('Bike added to cart successfully!');
                window.location.href = 'user_dashboard.php';
            </script>";
    // echo "Bike added to cart successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
