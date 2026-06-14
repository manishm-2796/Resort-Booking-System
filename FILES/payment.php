<?php
session_start();
include 'db_connect.php';
require 'vendor/autoload.php';

use Razorpay\Api\Api;

if (!isset($_SESSION['UserID'])) {
    die("Please login first. <a href='login.html'>Login here</a>");
}

$bookingID = $_GET['bookingID'];
$amount = $_GET['amount'];
$upiID = "yourupi@bank"; // Replace with your actual UPI ID

// Razorpay API Keys (Test Mode)
$api_key = "rzp_test_your_key_id"; // Replace with your test key
$api_secret = "your_key_secret"; // Replace with your test secret

$api = new Api($api_key, $api_secret);
$orderData = [
    'receipt' => 'order_' . rand(1000, 9999),
    'amount' => $amount * 100, // Convert to paisa
    'currency' => 'INR',
    'payment_capture' => 1
];
$order = $api->order->create($orderData);
$orderID = $order['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Options</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Choose Payment Method</h2>
        <p><strong>Booking ID:</strong> <?= $bookingID ?></p>
        <p><strong>Amount to Pay:</strong> ₹<?= $amount ?></p>

        <!-- UPI Payment Option -->
        <h3>UPI Payment</h3>
        <p>Scan this QR code or click the button below to pay via UPI:</p>
        <img src="upi_qr.png" alt="UPI QR Code" width="200"> <!-- Add your UPI QR code image -->
        <a href="upi://pay?pa=<?= $upiID ?>&pn=ResortBooking&mc=1234&tid=<?= time() ?>&tr=<?= $bookingID ?>&tn=RoomBooking&am=<?= $amount ?>&cu=INR"
           class="pay-btn">Pay via UPI</a>

        <!-- Razorpay Payment Button -->
        <h3>Pay with Razorpay</h3>
        <form action="verify_payment.php" method="POST">
            <script src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="<?= $api_key ?>"
                data-amount="<?= $amount * 100 ?>"
                data-currency="INR"
                data-order_id="<?= $orderID ?>"
                data-buttontext="Pay with Razorpay"
                data-name="Resort Booking"
                data-description="Room Booking Payment"
                data-image="your_logo_url"
                data-prefill.name="<?= $_SESSION['UserName'] ?>"
                data-prefill.email="test@example.com"
                data-theme.color="#F37254">
            </script>
            <input type="hidden" name="order_id" value="<?= $orderID ?>">
        </form>

        <p>After payment, <a href="verify_payment.php?bookingID=<?= $bookingID ?>">Click here to verify</a></p>
    </div>
</body>
</html>
