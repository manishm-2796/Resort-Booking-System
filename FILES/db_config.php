<?php
$servername = "localhost";
$username = "root";  // Change this if using a different user
$password = "root";      // Change this if you set a password in MySQL
$dbname = "resort_booking"; // Change this to your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
