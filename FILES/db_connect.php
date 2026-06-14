<?php

$servername = "localhost";  // Change this if your database is on another server
$username = "root";         // Change this if you have a different database user
$password = "root";         // Use your MySQL password if any
$dbname = "resort_booking"; // Make sure this is your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
