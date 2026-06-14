<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['UserID'])) {
    die("Please login first. <a href='login.html'>Login here</a>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_SESSION['UserID'];
    $roomType = $_POST['roomType'];
    $checkIn = $_POST['checkInDate'];
    $checkOut = $_POST['checkOutDate'];
    $specialRequest = $_POST['specialRequests'];

    if (strtotime($checkOut) <= strtotime($checkIn)) {
        die("Invalid dates. Check-out must be after Check-in. <a href='booking.php'>Go Back</a>");
    }

    $sql = "SELECT RoomID, Price FROM Rooms WHERE RoomType = ? AND Availability = 'Available' LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $roomType);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $room = $result->fetch_assoc();
        $roomID = $room['RoomID'];
        $pricePerNight = $room['Price'];

        $days = (strtotime($checkOut) - strtotime($checkIn)) / (60 * 60 * 24);
        $totalPrice = $days * $pricePerNight;

        $insertBooking = "INSERT INTO Bookings (UserID, RoomID, CheckInDate, CheckOutDate, TotalPrice, Status, SpecialRequest) 
                          VALUES (?, ?, ?, ?, ?, 'Pending', ?)";
        $stmt = $conn->prepare($insertBooking);
        $stmt->bind_param("iissds", $userID, $roomID, $checkIn, $checkOut, $totalPrice, $specialRequest);

        if ($stmt->execute()) {
            $bookingID = $stmt->insert_id;
            header("Location: payment.html?bookingID=$bookingID&amount=$totalPrice");
            exit();
        }
         else {
            die("Error: " . $conn->error);
        }
    } else {
       die("No available rooms for the selected type. <a href='booking.php'>Try Again</a>");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Stay</title>
    <style>
        body {
            background: url('resort1.jpg') no-repeat center center/cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 40%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.5);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 30px auto;
            text-align: center;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .button {
            background-color: orange;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .button:hover {
            background-color: darkorange;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Book Your Stay</h2>
        <form action="booking.php" method="POST">
            <input type="text" name="fullName" placeholder="Full Name" 
                   value="<?php echo isset($_SESSION['UserName']) ? $_SESSION['UserName'] : ''; ?>" required readonly>

            <input type="email" name="email" placeholder="Email" 
                   value="<?php echo isset($_SESSION['UserEmail']) ? $_SESSION['UserEmail'] : ''; ?>" required readonly>

            <input type="text" name="contact" value="<?php echo $_SESSION['contact'] ?? ''; ?>" placeholder="Contact Number" required readonly>

        <select name="roomType" required>
    <?php
    include 'db_connect.php'; // Add this only if not already included above
    $roomTypeQuery = "SELECT DISTINCT RoomType FROM Rooms WHERE Availability = 'Available'";
    $roomTypeResult = $conn->query($roomTypeQuery);
    if ($roomTypeResult->num_rows > 0) {
        while ($type = $roomTypeResult->fetch_assoc()) {
            echo "<option value='" . $type['RoomType'] . "'>" . $type['RoomType'] . "</option>";
        }
    } else {
        echo "<option disabled>No rooms available</option>";
    }
    ?>
</select>
 
            <input type="date" name="checkInDate" required>
            <input type="date" name="checkOutDate" required>

            <textarea name="specialRequests" placeholder="Special Requests?"></textarea>

            <button type="submit" class="button">Proceed to Payment</button>
        </form>
    </div>
</body>
</html>
