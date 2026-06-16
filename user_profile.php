<?php
session_start();
include 'config.php'; // Include your database connection file
include 'user_navbar.php'; // Include your navbar

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch user profile information
$sql = "SELECT first_name, last_name, email, profile_picture FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Failed to prepare statement: " . $conn->error);
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found.";
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "User not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 56px; /* Adjusted for the fixed navbar */
        }
        .profile-card {
            max-width: 600px;
            margin: 0 auto;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            background-color: #ffffff;
            padding: 20px;
            text-align: center;
            border: 1px solid #dee2e6;
        }
        .profile-card img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid #007bff;
        }
        .profile-card h2 {
            margin-top: 20px;
            font-size: 2rem;
            color: #343a40;
        }
        .profile-card p {
            font-size: 1.1rem;
            color: #6c757d;
        }
        .profile-card .btn-edit {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            transition: background-color 0.3s, transform 0.3s;
        }
        .profile-card .btn-edit:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .profile-card .btn-edit:focus {
            outline: none;
        }
    </style>
</head>
<body>
    <?php include 'user_navbar.php'; // Include your navbar ?>

    <div class="container mt-5">
        <div class="profile-card card">
            <?php 
            // Check if the profile picture exists and display a placeholder if not
            $profilePicture = !empty($user['profile_picture']) && file_exists('uploads/' . $user['profile_picture']) 
                ? 'uploads/' . $user['profile_picture'] 
                : 'uploads/default-profile.png'; // Placeholder image
            ?>
            <img src="<?php echo htmlspecialchars($profilePicture); ?>">
            <h2><?php echo htmlspecialchars($user['first_name']) . ' ' . htmlspecialchars($user['last_name']); ?></h2>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <a href="user_profile_update.php" class="btn btn-edit">Edit Profile</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
