<?php
include 'admin_check.php'; // Admin authentication check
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
            background: #f4f4f4;
            text-align: center;
        }
        .container {
            margin: 50px auto;
            width: 50%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }
        h2 {
            color: #333;
        }
        button {
            padding: 10px 20px;
            margin: 10px;
            font-size: 16px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: darkblue;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Reports</h2>
        <p>Select a report to download:</p>
        <a href="daily_report.php"><button>Download Daily Report (Excel)</button></a>
        <a href="weekly_report.php"><button>Download Weekly Report (Excel)</button></a>
        <a href="monthly_report.php"><button>Download Monthly Report (Excel)</button></a>
    </div>
</body>
</html>
