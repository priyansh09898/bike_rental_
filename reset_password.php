<?php
session_start();
include 'config.php';

$alert = "";
$newPassword = "";

// 1️⃣ Get token from URL
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("<h2 style='text-align:center;color:red;'>Invalid password reset link.</h2>");
}

$token = $_GET['token'];

// 2️⃣ Verify token in DB
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=? AND reset_expires > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<h2 style='text-align:center;color:red;'>Invalid or expired password reset link.</h2>");
}

$user = $result->fetch_assoc();
$user_id = $user['id'];

// 3️⃣ Handle new password submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check match
    if ($password !== $confirm_password) {
        $alert = "<div class='alert alert-warning text-center'>⚠️ Passwords do not match.</div>";
    }
    // Strong password validation (min 8 chars, 1 uppercase, 1 number, 1 special char)
    elseif (!preg_match("/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $alert = "<div class='alert alert-danger text-center'>⚠️ Password must be at least 8 characters, contain 1 uppercase letter, 1 number, and 1 special character.</div>";
    }
    else {
        $newPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?");
        $stmt->bind_param("si", $newPassword, $user_id);

        if ($stmt->execute()) {
            $alert = "<div class='alert alert-success text-center'>
                        ✅ Password update successful! You will be redirected to login page in 5 seconds...
                      </div>
                      <script>
                          // Disable form to prevent re-submit
                          document.querySelector('form').style.display = 'none';
                          setTimeout(function(){
                              window.location.href = 'user_login.php';
                          }, 5000);
                      </script>";
        } else {
            $alert = "<div class='alert alert-danger text-center'>❌ Failed to update password. Please try again.</div>";
        }
    }
}
?>
<!DOCTYPE html>
    <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4 rounded-4" style="width: 400px;">
        <h3 class="text-center mb-3">🔒 Reset Password</h3>
        <?= $alert ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Enter New Password</label>
                <input type="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="8">
            </div>
            <button type="submit" class="btn btn-success w-100">Update Password</button>
        </form>
    </div>
</body>
</html>