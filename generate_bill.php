<?php
require('fpdf185/fpdf.php');
include('config.php'); // Assuming this is your database connection file

// Function to get user details
function getUserDetails($userId, $conn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Function to get order details
function getOrderDetails($orderId, $conn) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Function to get bike details
function getBikeDetails($bikeId, $conn) {
    $stmt = $conn->prepare("SELECT * FROM bikes WHERE id = ?");
    $stmt->bind_param("i", $bikeId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Fetching order ID from URL (e.g., ?order_id=)
$order_id = $_GET['order_id'];
$order = getOrderDetails($order_id, $conn);
$user = getUserDetails($order['user_id'], $conn);
$bike = getBikeDetails($order['bike_id'], $conn);

// Create PDF instance
$pdf = new FPDF();
$pdf->AddPage();

// Company Header
$pdf->Image('images/AD2.png', 10, 10, 30); // Company logo, adjust size as needed
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 10, 'ADVENTURE DRIVE', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, 'Your Ultimate Destination for Premium Bikes & Accessories', 0, 1, 'C');
$pdf->Cell(0, 8, 'www.adventuredrive.com', 0, 1, 'C');

// Line break and horizontal line
$pdf->Ln(5);
$pdf->SetY(40);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

// Billing Information Section
$pdf->SetY(50);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Billing Details', 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Name: ' . $user['first_name'] . ' ' . $user['last_name'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Email: ' . $user['email'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Phone: ' . $user['phone'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Address: ' . $user['address_line1'], 0, 1, 'L');
$pdf->Cell(0, 10, $user['city'] . ', ' . $user['state'] . ' - ' . $user['postal_code'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Country: ' . $user['country'], 0, 1, 'L');

// Line break and horizontal line
$pdf->Ln(5);
$pdf->SetY($pdf->GetY() + 5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

// Order Summary Section
$pdf->SetY($pdf->GetY() + 10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Order Summary', 0, 1, 'L');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Order ID: ' . $order['id'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Order Date: ' . date('d M Y', strtotime($order['created_at'])), 0, 1, 'L');
$pdf->Cell(0, 10, 'Status: ' . $order['status'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Payment Method: ' . $order['payment_method'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Payment Status: ' . $order['payment_status'], 0, 1, 'L');
$pdf->Cell(0, 10, 'Last Update: ' . date('d M Y', strtotime($order['status_updated_at'])), 0, 1, 'L');

// Line break and horizontal line

$pdf->SetY($pdf->GetY() + 5);
$pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());

// Bike Details Section (Table Format)
$pdf->SetY($pdf->GetY() + 10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Bike Details', 0, 1, 'L');

// Table Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(80, 10, 'Item', 1, 0, 'C');
$pdf->Cell(30, 10, 'Unit Price', 1, 0, 'C');
$pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
$pdf->Cell(30, 10, 'Total Price', 1, 1, 'C');

// Table Row
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(80, 10, $bike['name'], 1, 0, 'L');
$pdf->Cell(30, 10, '$' . number_format($bike['price'], 2), 1, 0, 'R');
$pdf->Cell(30, 10, $order['quantity'], 1, 0, 'C');
$pdf->Cell(30, 10, '$' . number_format($order['total_price'], 2), 1, 1, 'R');



// Final Section: Totals and Footer
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Order Total Price: $' . number_format($order['total_price'], 2), 0, 1, 'L');

// Footer: Thank You Message
$pdf->SetFont('Arial', 'I', 12);
$pdf->Cell(0, 10, 'Thank you for shopping with ADVENTURE DRIVE!', 0, 1, 'C');

// Draw border around the entire page
$borderMargin = 10;
$pdf->Rect($borderMargin, $borderMargin, $pdf->GetPageWidth() - 2 * $borderMargin, $pdf->GetPageHeight() - 2 * $borderMargin);

// Output the PDF
$pdf->Output('D', 'Invoice_Order_' . $order['id'] . '.pdf');
?>
