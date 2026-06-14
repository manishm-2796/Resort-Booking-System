<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "root", "resort_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get booking ID
$booking_id = $_GET['booking_id'];

// Fetch booking details
$sql = "SELECT * FROM bookings WHERE id = $booking_id";
$result = $conn->query($sql);
$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmation</title>
</head>
<body>
    <h2>Thank You! Your Booking is Confirmed 🎉</h2>
    <p><strong>Booking ID:</strong> <?php echo $booking['id']; ?></p>
    <p><strong>Name:</strong> <?php echo $booking['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $booking['email']; ?></p>
    <p><strong>Check-in Date:</strong> <?php echo $booking['checkin']; ?></p>
    <p><strong>Check-out Date:</strong> <?php echo $booking['checkout']; ?></p>
    <p><strong>Room Type:</strong> <?php echo $booking['room_type']; ?></p>
    <p><strong>Guests:</strong> <?php echo $booking['guests']; ?></p>
    <a href="index.html">Back to Home</a>
</body>
</html>

<?php $conn->close(); ?>
