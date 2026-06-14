<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('resort.jpg') no-repeat center center fixed;
            background-size: cover;
            text-align: center;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .report-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0px 0px 10px rgba(255, 255, 255, 0.3);
        }

        h2 {
            margin-bottom: 20px;
        }

        a, button {
            display: block;
            background: #ff6600;
            color: white;
            padding: 10px;
            text-decoration: none;
            margin: 10px 0;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        a:hover, button:hover {
            background: #ff4500;
        }

        input[type="date"] {
            width: 90%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
        }

        form {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <h2>📊 Booking Reports</h2>
        <a href="daily_report.php">📅 Download Daily Report</a>
        <a href="weekly_report.php">📆 Download Weekly Report</a>
        <a href="monthly_report.php">📊 Download Monthly Report</a>

        <form action="custom_report.php" method="GET">
            <label>Select Date:</label>
            <input type="date" name="report_date" required>
            <button type="submit">📂 Download Custom Report</button>
        </form>

        <a href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>
