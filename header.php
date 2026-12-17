<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบรับสมัครนักเรียนออนไลน์ - วิทยาลัยอาชีวศึกษาสิงห์บุรี</title>
    <style>
        body {
            font-family: 'Sarabun', 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            color: #333;
        }
        .header {
            background-color: #003366;
            color: #ffffff;
            text-align: center;
            padding: 28px 16px;
        }
        .header h1 {
            margin: 0 0 8px 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .navbar {
            background-color: #ffffff;
            text-align: center;
            padding: 14px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }
        .navbar a {
            color: #003366;
            text-decoration: none;
            margin: 0 18px;
            font-size: 16px;
            font-weight: bold;
            padding-bottom: 4px;
            border-bottom: 2px solid transparent;
            transition: border-color 0.2s, color 0.2s;
        }
        .navbar a:hover,
        .navbar a.active {
            color: #0055aa;
            border-bottom-color: #0055aa;
        }
        .container {
            max-width: 960px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        h2 {
            color: #003366;
            margin-top: 0;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background-color: #003366;
            color: #ffffff;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 15px;
        }
        .btn {
            background-color: #003366;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0055aa;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .cards {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .card {
            flex: 1;
            min-width: 180px;
            background-color: #f0f4f8;
            border-left: 5px solid #003366;
            padding: 16px;
            border-radius: 6px;
        }
        .card h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
            color: #555;
        }
        .card .num {
            font-size: 28px;
            font-weight: bold;
            color: #003366;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ระบบรับสมัครนักเรียนออนไลน์</h1>
        <p>วิทยาลัยอาชีวศึกษาสิงห์บุรี</p>
    </div>
    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    <div class="navbar">
        <a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">สมัครเรียน</a>
        <a href="list.php" class="<?= $current === 'list.php' ? 'active' : '' ?>">รายชื่อผู้สมัคร</a>
        <a href="summary.php" class="<?= $current === 'summary.php' ? 'active' : '' ?>">สรุปผล</a>
    </div>
