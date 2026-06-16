<?php
/**
 * Password Hashing Script
 * This script will hash all existing plain text passwords in the database
 * Run this script ONCE to upgrade your database security
 */

include 'config.php';

echo "<h2>Password Hashing Script</h2>";
echo "<p>This script will hash all existing passwords in your database.</p>";

// Hash passwords for users table
echo "<h3>Processing Users Table...</h3>";
$userQuery = "SELECT id, username, password FROM users";
$userResult = $conn->query($userQuery);

if ($userResult->num_rows > 0) {
    $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    
    while ($row = $userResult->fetch_assoc()) {
        // Check if password is already hashed (hashed passwords are 60 characters)
        if (strlen($row['password']) !== 60) {
            $hashedPassword = password_hash($row['password'], PASSWORD_DEFAULT);
            $updateStmt->bind_param("si", $hashedPassword, $row['id']);
            
            if ($updateStmt->execute()) {
                echo "✓ Hashed password for user: " . htmlspecialchars($row['username']) . "<br>";
            } else {
                echo "✗ Failed to hash password for user: " . htmlspecialchars($row['username']) . "<br>";
            }
        } else {
            echo "→ Password already hashed for user: " . htmlspecialchars($row['username']) . "<br>";
        }
    }
    $updateStmt->close();
} else {
    echo "No users found in database.<br>";
}

// Hash passwords for admins table
echo "<h3>Processing Admins Table...</h3>";
$adminQuery = "SELECT id, username, password FROM admins";
$adminResult = $conn->query($adminQuery);

if ($adminResult->num_rows > 0) {
    $updateStmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
    
    while ($row = $adminResult->fetch_assoc()) {
        // Check if password is already hashed (hashed passwords are 60 characters)
        if (strlen($row['password']) !== 60) {
            $hashedPassword = password_hash($row['password'], PASSWORD_DEFAULT);
            $updateStmt->bind_param("si", $hashedPassword, $row['id']);
            
            if ($updateStmt->execute()) {
                echo "✓ Hashed password for admin: " . htmlspecialchars($row['username']) . "<br>";
            } else {
                echo "✗ Failed to hash password for admin: " . htmlspecialchars($row['username']) . "<br>";
            }
        } else {
            echo "→ Password already hashed for admin: " . htmlspecialchars($row['username']) . "<br>";
        }
    }
    $updateStmt->close();
} else {
    echo "No admins found in database.<br>";
}

echo "<h3>Password Hashing Complete!</h3>";
echo "<p><strong>Important:</strong> After running this script, you need to update your login files to use password_verify() instead of direct comparison.</p>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";

$conn->close();
?>

