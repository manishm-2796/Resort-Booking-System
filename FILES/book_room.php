<?php
session_start();
require_once "db_config.php"; // Database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if required fields are set
    if (
        empty($_POST['user_id']) || empty($_POST['room_id']) ||
        empty($_POST['checkin_date']) || empty($_POST['checkout_date'])
    ) {
        die("Error: All fields are required.");
    }

    // Get form values
    $userID = intval($_POST['user_id']);
    $roomID = intval($_POST['room_id']);
    $checkinDate = $_POST['checkin_date'];
    $checkoutDate = $_POST['checkout_date'];

    // Insert booking into the database
    $sql = "INSERT INTO Bookings (UserID, RoomID, CheckInDate, CheckOutDate) VALUES (?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iiss", $userID, $roomID, $checkinDate, $checkoutDate);

        if ($stmt->execute()) {
            echo "Booking successful!";

            // 🛑 **Now update the room availability to 0**
            $updateRoom = "UPDATE Rooms SET Availability = 0 WHERE RoomID = ?";
            $stmtUpdate = $conn->prepare($updateRoom);
            $stmtUpdate->bind_param("i", $roomID);
            $stmtUpdate->execute();
            $stmtUpdate->close();

            echo "<br>Room status updated to unavailable.";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing booking statement: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Error: Form was not submitted using POST method.";
}
?>
