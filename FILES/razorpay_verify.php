<?php
include('config.php'); // Include Razorpay credentials
require('vendor/autoload.php');

use Razorpay\Api\Api;
$keyId='rzp_test_BJNwX4ImRce5Q2';
$keySecret='cQGtpxc8ptuo9XjHThhLcNAE';
session_start();
include 'db_connect.php'; // Ensure DB connection

$api = new Api($keyId, $keySecret);

$payment_id = $_GET['payment_id'] ?? null;
$bookingID = $_GET['bookingID'] ?? null;
$amount = $_GET['amount'] ?? null;

if (!$payment_id || !$bookingID || !$amount) {
    die("Invalid request!");
}

try {
    // Fetch payment details from Razorpay
    $payment = $api->payment->fetch($payment_id);

   // if ($payment->status == 'captured') {
        // Update booking status in DB
        $updateQuery = "UPDATE bookings SET Status='Confirmed', PaymentID='$payment_id' WHERE BookingID=$bookingID";
        $result = mysqli_query($conn, $updateQuery);

        if ($result) {
            echo "Payment Successful!";
        } else {
            echo "Database update failed!";
        }
   // }
   // else {
       // echo "Payment Failed!";
   // }
} catch (Exception $e) {
    echo "Payment Failed! Error: " . $e->getMessage();
}
?>
