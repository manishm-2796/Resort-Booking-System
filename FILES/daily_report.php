<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

require 'vendor/autoload.php'; // Ensure PhpSpreadsheet is included

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create new Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setCellValue('A1', 'Booking Report');
$sheet->setCellValue('A2', 'Check-In Date');
$sheet->setCellValue('B2', 'Customer Name');
$sheet->setCellValue('C2', 'No. of Persons');
$sheet->setCellValue('D2', 'Total Price');

// Database connection
include 'db_connect.php';

// Fetch Data with Correct Column Names
$query = "SELECT b.CheckInDate, u.FirstName, u.LastName, u.NoOfPersons, b.TotalPrice 
          FROM bookings b
          JOIN users u ON b.UserID = u.UserID
          WHERE DATE(b.CheckInDate) = CURDATE()";  // Fetch today's bookings

$result = mysqli_query($conn, $query);

$row = 3; // Start from row 3 in Excel
while ($data = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue("A$row", $data['CheckInDate']);
    $sheet->setCellValue("B$row", $data['FirstName'] . " " . $data['LastName']);
    $sheet->setCellValue("C$row", $data['NoOfPersons']);
    $sheet->setCellValue("D$row", $data['TotalPrice']);
    $row++;
}

// Set Headers for Download
$writer = new Xlsx($spreadsheet);
$filename = "Daily_Report.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
?>
