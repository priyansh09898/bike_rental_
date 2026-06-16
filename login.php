<?php
session_start();
include 'config.php'; // Include your database connection file

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // ---------- Check if Admin ----------
        $adminQuery = "SELECT * FROM admins WHERE username = ?";
        $adminStmt = $conn->prepare($adminQuery);
        $adminStmt->bind_param("s", $username);
        $adminStmt->execute();
        $adminResult = $adminStmt->get_result();

        if ($adminResult->num_rows === 1) {
            $adminRow = $adminResult->fetch_assoc();
            // Check password (supports both hashed and plain text for transition)
            if (password_verify($password, $adminRow['password']) || $password === $adminRow['password']) {
                $_SESSION['admin'] = $username;
                $_SESSION['admin_id'] = $adminRow['id'];
                $adminStmt->close();
                header("Location: admin_dashboard.php");
                exit;
            }
        }
        $adminStmt->close();

        // ---------- Check if User ----------
        $userQuery = "SELECT * FROM users WHERE username = ?";
        $userStmt = $conn->prepare($userQuery);
        $userStmt->bind_param("s", $username);
        $userStmt->execute();
        $userResult = $userStmt->get_result();

        if ($userResult->num_rows === 1) {
            $userRow = $userResult->fetch_assoc();
            // Check password (supports both hashed and plain text for transition)
            if (password_verify($password, $userRow['password']) || $password === $userRow['password']) {
                $_SESSION['user_id'] = $userRow['id'];
                $_SESSION['username'] = $userRow['username'];
                $userStmt->close();
                header("Location: user_dashboard.php");
                exit;
            }
        }
        $userStmt->close();

        // ---------- If neither matches ----------
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bike Rent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #6a11cb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 35px;
        }
        .login-container h2 {
            text-align: center;
            color: #007bff;
            font-weight: 700;
            margin-bottom: 25px;
        }
        label {
            font-weight: 600;
            color: #333;
        }
        .form-control {
            border-radius: 6px;
        }
        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 6px;
            width: 100%;
            padding: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .mt-3 a {
            display: block;
            text-align: center;
            color: #007bff;
            text-decoration: none;
        }
        .mt-3 a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Log In</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="" method="post" autocomplete="off">
            <div class="mb-3">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary">Log In</button>
        </form>

        <div class="mt-3">
            <a href="user_signup.html">Don't have an account? Sign Up</a>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</body>
</html>
