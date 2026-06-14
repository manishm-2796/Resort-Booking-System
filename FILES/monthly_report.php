<?php
include 'db_connect.php'; // Database connection
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Get current month bookings based on CheckInDate
$currentMonth = date('Y-m'); // Format: YYYY-MM
$sql = "SELECT * FROM bookings WHERE DATE_FORMAT(CheckInDate, '%Y-%m') = '$currentMonth'";
$result = $conn->query($sql);

// Create Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Header
$sheet->setCellValue('A1', 'Booking ID');
$sheet->setCellValue('B1', 'User ID');
$sheet->setCellValue('C1', 'Room ID');
$sheet->setCellValue('D1', 'Check-in Date');
$sheet->setCellValue('E1', 'Check-out Date');
$sheet->setCellValue('F1', 'Total Price');
$sheet->setCellValue('G1', 'Status');

// Fill Data
$row = 2;
if ($result->num_rows > 0) {
    while ($data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $data['BookingID']);
        $sheet->setCellValue('B' . $row, $data['UserID']);
        $sheet->setCellValue('C' . $row, $data['RoomID']);
        $sheet->setCellValue('D' . $row, $data['CheckInDate']);
        $sheet->setCellValue('E' . $row, $data['CheckOutDate']);
        $sheet->setCellValue('F' . $row, $data['TotalPrice']);
        $sheet->setCellValue('G' . $row, $data['Status']);
        $row++;
    }
}

// Auto size columns
foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Save Excel File
$writer = new Xlsx($spreadsheet);
$fileName = "monthly_report_" . date('Y_m') . ".xlsx";
$writer->save($fileName);

// Download Excel
header("Content-Disposition: attachment; filename=\"$fileName\"");
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
readfile($fileName);
unlink($fileName); // Delete after download

exit();
?>
