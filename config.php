<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bike";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Ensure UTF-8 charset for consistent behavior
if (method_exists($conn, 'set_charset')) {
    $conn->set_charset('utf8mb4');
}

// ✅ Razorpay configuration (only public key stored here)
$razorpay_key_id = 'rzp_test_RNpjOymizo1cST'; // Your public key
?>
