<?php
session_start();
include 'db_connect.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $firstName = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contactNumber = $_POST['contactNumber'];
    $address = $_POST['address'];
    $aadharNo = $_POST['aadharNo'];
    $purposeOfBooking = $_POST['purposeOfBooking'];
    $noOfPersons = $_POST['noOfPersons'];
    $userType = "Guest"; // Default user type

    // ✅ Check if email or Aadhar number already exists
    $checkStmt = $conn->prepare("SELECT Email FROM users WHERE LOWER(Email) = ? OR AadharNo = ?");
    if (!$checkStmt) {
        die("❌ Error preparing email check statement: " . $conn->error);
    }
    $checkStmt->bind_param("ss", $email, $aadharNo);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        die("❌ Error: Email or Aadhar No already registered.");
    }
    $checkStmt->close();

    // ✅ Validate Password Strength
    if (strlen($password) < 6) {
        die("❌ Error: Password must be at least 6 characters.");
    }

    // ✅ Hash Password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // ✅ Insert User Data
    $stmt = $conn->prepare("INSERT INTO users (Title, FirstName, MiddleName, LastName, Email, Password, ContactNumber, Address, AadharNo, PurposeOfBooking, NoOfPersons, UserType) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("❌ Error preparing insert statement: " . $conn->error);
    }
    $stmt->bind_param("ssssssssssis", $title, $firstName, $middleName, $lastName, $email, $hashedPassword, $contactNumber, $address, $aadharNo, $purposeOfBooking, $noOfPersons, $userType);

    if ($stmt->execute()) {
        header("Location: registration_success.html");
        exit();
    } else {
        die("❌ Error executing statement: " . $stmt->error);
    }
}
?>
