<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .sidebar {
            width: 25%;
            padding: 20px;
            border-right: 1px solid #ddd;
        }
        .sidebar h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .sidebar button {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            background: #4FE6DB;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        .sidebar button:hover {
            background: #45a049;
        }
        .content {
            width: 75%;
            padding: 20px;
        }
        .content h1 {
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f5f5f5;
            font-weight: bold;
        }
        table td {
            background: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>Welcome</h2>
            <button onclick="location.href='dashboard.php'">My Account</button>
            <button onclick="location.href='request-book.php'">Request Book</button>
            <button onclick="location.href='book-report.php'">Book Report</button>
            <button onclick="location.href='logout.php'">LOGOUT</button>
        </div>
        <div class="content">
            <h1>My Account</h1>
            <table>
                <tr>
                    <th>Person Name</th>
                    <td><?php echo $user['name']; ?></td>
                </tr>
                <tr>
                    <th>Person Email</th>
                    <td><?php echo $user['email']; ?></td>
                </tr>
                <tr>
                    <th>Account Type</th>
                    <td><?php echo $user['account_type']; ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
