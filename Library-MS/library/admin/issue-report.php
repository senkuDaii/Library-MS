<?php
session_start();
include('../include/conn.php');

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

// Fetch issued books data from the database
$sql = "SELECT issued_books.IssueId, issued_books.IssueDate, issued_books.ReturnDate, students.Name AS StudentName, books.Title AS BookTitle
        FROM issued_books
        JOIN students ON issued_books.StudentId = students.StudentId
        JOIN books ON issued_books.BookId = books.BookId
        ORDER BY issued_books.IssueDate DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Report</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1f2833, #0B0C10);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .report-container {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #66FCF1;
            margin-bottom: 20px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background: #45A29E;
        }
        td {
            background: #0B0C10;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            background: #45A29E;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        a:hover {
            background: #66FCF1;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <h1>Issued Books Report</h1>
        <table>
            <thead>
                <tr>
                    <th>Issue ID</th>
                    <th>Student Name</th>
                    <th>Book Title</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['IssueId'] . "</td>";
                        echo "<td>" . $row['StudentName'] . "</td>";
                        echo "<td>" . $row['BookTitle'] . "</td>";
                        echo "<td>" . $row['IssueDate'] . "</td>";
                        echo "<td>" . $row['ReturnDate'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No issued books found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
