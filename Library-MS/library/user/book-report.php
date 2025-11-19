<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM book_requests WHERE user_id='$user_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Report</title>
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
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-requests {
            font-size: 1.2em;
            color: #666;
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
            <h1>Book Report</h1>
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <table>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td><?php echo htmlspecialchars($row['reason']); ?></td>
                            <td><?php echo isset($row['status']) ? htmlspecialchars($row['status']) : 'N/A'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else : ?>
                <p class="no-requests">No book requests found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
