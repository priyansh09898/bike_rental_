<?php
session_start();
include 'config.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_name = trim($_POST['username']);
    $admin_password = trim($_POST['password']);

    if (empty($admin_name) || empty($admin_password)) {
        echo "<script>alert('All fields are required!');window.location.href='admin_login.html';</script>";
        exit();
    }

    // Secure authentication checking using prepared statements
    $chk_admin_qry = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($chk_admin_qry);
    $stmt->bind_param("s", $admin_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin_row = $result->fetch_assoc();
        // Check password (supports both hashed and plain text for transition)
        if (password_verify($admin_password, $admin_row['password']) || $admin_password === $admin_row['password']) {
            // Save admin info in session
            $_SESSION["admin_name"] = $admin_name;
            $_SESSION["admin_id"] = $admin_row['id'];
            $_SESSION["admin"] = $admin_name;
            $stmt->close();
            header("Location: admin_dashboard.php");
            exit();
        }
    }
    $stmt->close();
    
    echo "<script>alert('Invalid Username or Password');window.location.href='admin_login.html';</script>";
} else {
    echo "<script>alert('Invalid request method');window.location.href='admin_login.html';</script>";
}
?>
