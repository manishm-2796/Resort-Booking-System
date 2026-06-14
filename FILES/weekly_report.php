<?php
include 'admin_check.php';
include 'db_connect.php';

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set headers for Excel file
$sheet->setCellValue('A1', 'Booking ID');
$sheet->setCellValue('B1', 'User ID');
$sheet->setCellValue('C1', 'Room ID');
$sheet->setCellValue('D1', 'Check-in Date');
$sheet->setCellValue('E1', 'Check-out Date');
$sheet->setCellValue('F1', 'Total Price');
$sheet->setCellValue('G1', 'Status');

// Fetch bookings for the current week based on CheckInDate
$query = "SELECT * FROM bookings WHERE YEARWEEK(CheckInDate, 1) = YEARWEEK(CURDATE(), 1)";
$result = $conn->query($query);

$row = 2;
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

// Generate and output the Excel file
$writer = new Xlsx($spreadsheet);
$filename = 'Weekly_Booking_Report_' . date('Y-m-d') . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
$writer->save('php://output');
exit;
?>
