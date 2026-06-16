<?php
session_start();
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; 

$alert = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Generate token & expiry
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE id=?");
        $stmt->bind_param("ssi", $token, $expires, $user['id']);
        $stmt->execute();

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $domain = $_SERVER['HTTP_HOST'];
        $reset_link = $protocol . "://" . $domain . "/reset_password.php?token=" . $token;

        // Send email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'kkansagara543@gmail.com';
            $mail->Password   = 'mqoimcwweahretfp'; // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('kkansagara543@gmail.com', 'Bike Website');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Bike Website - Password Reset Request';
            $mail->Body    = "Click here to reset your password: <a href='$reset_link'>$reset_link</a>";

            $mail->send();
            $alert = "<div class='alert alert-success text-center'>✅ Reset link sent to <strong>$email</strong></div>";
        } catch (Exception $e) {
            $alert = "<div class='alert alert-danger text-center'>❌ Mailer Error: {$mail->ErrorInfo}</div>";
        }
    } else {
        $alert = "<div class='alert alert-warning text-center'>⚠️ No account found with that email.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4 shadow" style="max-width:400px;width:100%;">
        <h3 class="text-center mb-3">Forgot Password</h3>
        <?php echo $alert; ?>
        <form method="post" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
