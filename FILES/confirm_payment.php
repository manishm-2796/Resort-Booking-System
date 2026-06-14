<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookingID = htmlspecialchars($_POST['bookingID']);
    $amount = htmlspecialchars($_POST['amount']);
    $paymentMethod = htmlspecialchars($_POST['paymentMethod']);

    // Normally, payment processing logic would go here

    // Redirect to booking confirmation page after successful payment
    header("Location: booking_success.php");
    exit();
} else {
    // Redirect to home if accessed directly
    header("Location: index.html");
    exit();
}
?>
