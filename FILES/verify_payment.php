<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['UserID'])) {
    die("Please login first. <a href='login.html'>Login here</a>");
}

$bookingID = $_GET['bookingID'];

// Simulating payment verification (In a real system, use a payment gateway API)
$paymentSuccess = true; // Simulating success

if ($paymentSuccess) {
    $updatePayment = "UPDATE Bookings SET PaymentStatus = 'Paid', Status = 'Confirmed' WHERE BookingID = ?";
    $stmt = $conn->prepare($updatePayment);
    $stmt->bind_param("i", $bookingID);
    $stmt->execute();

    echo "Payment Successful! <a href='booking_success.php'>View Booking</a>";
} else {
    echo "Payment Failed. Please try again.";
}
?>
