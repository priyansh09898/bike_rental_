<?php
// Include the FPDF library
require('fpdf185/fpdf.php'); // Adjust the path to your FPDF file

// Include the database connection
include 'config.php';

// Fetch total sales and order counts
$sql = "SELECT 
            COUNT(id) AS total_orders, 
            SUM(total_price) AS total_sales 
        FROM orders";
$result = $conn->query($sql);
$reportData = $result->fetch_assoc();

// Fetch all orders
$sql = "SELECT o.id, u.username, b.name AS bike_name, o.quantity, o.total_price, o.status, o.status_updated_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN bikes b ON o.bike_id = b.id
        ORDER BY o.status_updated_at DESC";
$ordersResult = $conn->query($sql);
$allOrders = $ordersResult->fetch_all(MYSQLI_ASSOC);

// Create a new instance of FPDF with custom page size (e.g., A4)
$pdf = new FPDF('P', 'mm', 'A3'); // Use 'A4' for A4 size paper
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Add title with styling
$pdf->Cell(0, 10, 'Sales Report', 0, 1, 'C');
$pdf->Ln(10);

// Add total orders and sales with improved layout
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Summary', 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Total Orders: ' . number_format($reportData['total_orders']));
$pdf->Ln(6);
$pdf->Cell(0, 10, 'Total Sales: $' . number_format($reportData['total_sales'], 2));
$pdf->Ln(10);

// Add all orders section with table
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'All Orders', 0, 1, 'L');
$pdf->Ln(5);

// Table headers with adjusted column widths
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(30, 10, 'Order ID', 1);
$pdf->Cell(50, 10, 'Username', 1);
$pdf->Cell(60, 10, 'Bike', 1);
$pdf->Cell(30, 10, 'Quantity', 1);
$pdf->Cell(40, 10, 'Total Price', 1);
$pdf->Cell(30, 10, 'Status', 1);
$pdf->Cell(60, 10, 'Status Updated At', 1);
$pdf->Ln();

// Table data
$pdf->SetFont('Arial', '', 12);
foreach ($allOrders as $order) {
    $pdf->Cell(30, 10, $order['id'], 1);
    $pdf->Cell(50, 10, $order['username'], 1);
    $pdf->Cell(60, 10, $order['bike_name'], 1);
    $pdf->Cell(30, 10, $order['quantity'], 1);
    $pdf->Cell(40, 10, '$' . number_format($order['total_price'], 2), 1);
    $pdf->Cell(30, 10, $order['status'], 1);
    $pdf->Cell(60, 10, $order['status_updated_at'], 1);
    $pdf->Ln();
}

// Output the PDF as a download
$pdf->Output('D', 'order_report.pdf');
?>
