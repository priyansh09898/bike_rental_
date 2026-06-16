<?php
// Start session and output buffer
session_start();
ob_start();

// Include PHPExcel library
require_once 'PHPExcel-1.8.1/Classes/PHPExcel.php';

// Include database connection
include 'config.php';

// Create a new PHPExcel object
$excel = new PHPExcel();

// Set document properties
$excel->getProperties()->setCreator("Your Name")
    ->setLastModifiedBy("Your Name")
    ->setTitle("Order Report")
    ->setSubject("Order Report")
    ->setDescription("Order report including user, bike, and order details");

// Set default font
$excel->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

// Fetch all orders with additional 'brand' column
$sql = "SELECT o.id, u.username, b.name AS bike_name, b.brand, o.quantity, o.total_price, o.status, o.status_updated_at
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN bikes b ON o.bike_id = b.id
        ORDER BY o.status_updated_at DESC";
$result = $conn->query($sql);

// Add data to Excel sheet
$sheet = $excel->getActiveSheet();
$sheet->setTitle('Orders');

// Set column headers
$sheet->setCellValue('A1', 'Order ID')
      ->setCellValue('B1', 'Username')
      ->setCellValue('C1', 'Bike Name')
      ->setCellValue('D1', 'Brand')
      ->setCellValue('E1', 'Quantity')
      ->setCellValue('F1', 'Total Price')
      ->setCellValue('G1', 'Status')
      ->setCellValue('H1', 'Status Updated At');

// Write data to sheet
$row = 2;
while ($order = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $order['id'])
          ->setCellValue('B' . $row, $order['username'])
          ->setCellValue('C' . $row, $order['bike_name'])
          ->setCellValue('D' . $row, $order['brand']) // Adding brand info
          ->setCellValue('E' . $row, $order['quantity'])
          ->setCellValue('F' . $row, number_format($order['total_price'], 2))
          ->setCellValue('G' . $row, $order['status'])
          ->setCellValue('H' . $row, $order['status_updated_at']);
    $row++;
}

// Set column width for readability
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Redirect output to the browser (Excel2007 format)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Order_Report.xlsx"');
header('Cache-Control: max-age=0');

// Save the Excel file
$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
$writer->save('php://output');

// End output buffer and flush
ob_end_flush();
exit;
?>
