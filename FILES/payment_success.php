<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['UserID'])) {
    die("Please login first. <a href='login.html'>Login here</a>");
}

if (!isset($_GET['bookingID']) || !isset($_GET['amount'])) {
    die("Invalid payment request. <a href='booking.php'>Book Again</a>");
}

$bookingID = $_GET['bookingID'];
$totalAmount = $_GET['amount'];

$sql = "UPDATE Bookings SET Status = 'Confirmed' WHERE BookingID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $bookingID);

if ($stmt->execute()) {
    echo "<h2>Payment Successful!</h2>";
    echo "<p>Your booking (ID: $bookingID) is confirmed.</p>";
    echo "<p>Total Amount Paid: ₹$totalAmount</p>";
    echo "<a href='index.html'>Go to Home</a>";
} else {
    echo "<p>Error updating booking status: " . $conn->error . "</p>";
}
?>
