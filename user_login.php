<?php
session_start();
include 'config.php'; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // Secure query
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // check password (supports both hashed and plain text for transition)
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                // correct login - set consistent session variables
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header("Location: user_dashboard.php");
                exit();
            } else {
                $error = "Wrong User Name or Password, try again";
            }
        } else {
            $error = "Wrong User Name or Password, try again";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="alert alert-danger w-50 text-center">
        <?php echo $error ?? "Unexpected error!"; ?>
        <br><a href="login.php" class="btn btn-primary btn-sm mt-3">Back to Login</a>
    </div>
</body>
</html>
