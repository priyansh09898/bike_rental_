<?php
session_start();
include 'config.php'; // Include your database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Check if bike_id is set and valid
if (isset($_POST['bike_id']) && is_numeric($_POST['bike_id'])) {
    $bikeId = intval($_POST['bike_id']);
    
    // Check if the bike exists
    $sql = "SELECT id FROM bikes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $bikeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Check if the bike is already in the wishlist
        $sql = "SELECT * FROM wishlist WHERE user_id = ? AND bike_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $bikeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            // Insert bike into wishlist
            $sql = "INSERT INTO wishlist (user_id, bike_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $userId, $bikeId);
            
            if ($stmt->execute()) {
                echo "<script>
                        alert('Bike added to wishlist!');
                        window.location.href = 'user_dashboard.php';
                    </script>";
            } else {
                echo "<script>
                        alert('Error adding bike to wishlist.');
                        window.location.href = 'user_dashboard.php';
                    </script>";
            }
        } else {
            echo "<script>
                    alert('Bike already in wishlist!');
                    window.location.href = 'user_dashboard.php';
                </script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>
                alert('Bike does not exist.');
                window.location.href = 'user_dashboard.php';
            </script>";
    }
} else {
    echo "<script>
            alert('Invalid bike ID.');
            window.location.href = 'user_dashboard.php';
        </script>";
}
?>
