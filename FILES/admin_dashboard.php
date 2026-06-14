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
    <title>Admin Dashboard</title>
    <style>
        body {
            background: url('resort.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            color: white;
        }

        .dashboard-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            width: 400px;
            box-shadow: 0px 0px 10px rgba(255, 255, 255, 0.3);
        }

        h2 {
            margin-bottom: 20px;
        }

        .btn {
            display: block;
            background: #ff6600;
            color: white;
            border: none;
            padding: 10px;
            margin: 10px 0;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background: #ff4500;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>📊 Admin Dashboard</h2>
        <a href="daily_report.php" class="btn">Daily Report</a>
        <a href="weekly_report.php" class="btn">Weekly Report</a>
        <a href="monthly_report.php" class="btn">Monthly Report</a>
        <a href="admin_logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
