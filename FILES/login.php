<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM Users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && password_verify($password, $row['Password'])) {
        $_SESSION['UserID'] = $row['UserID'];
        $_SESSION['UserName'] = $row['FirstName'] . " " . $row['LastName'];
        $_SESSION['UserEmail'] = $row['Email'];
        $_SESSION['contact'] = $row['ContactNumber'];
        header("Location: booking.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password.');</script>";
    }
}
?>
