<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

// Fetch issued books along with student names and book titles
$sql = "SELECT issued_books.IssueId, issued_books.IssueDate, issued_books.ReturnDate, 
        students.StudentId, students.Name AS StudentName, 
        books.BookId, books.Title 
        FROM issued_books 
        INNER JOIN students ON issued_books.StudentId = students.StudentId 
        INNER JOIN books ON issued_books.BookId = books.BookId";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Report</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1f2833, #0B0C10);
            color: #fff;
            display: flex;
            overflow: hidden;
        }

        .container {
            display: flex;
            flex-direction: row;
            width: 100%;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #0B0C10;
            padding-top: 20px;
            position: fixed;
            height: 100%;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }

        .sidebar button {
            display: block;
            width: 100%;
            padding: 15px;
            background: #1f2833;
            color: #66FCF1;
            border: none;
            border-bottom: 1px solid #333;
            font-size: 1.1em;
            text-align: left;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
        }

        .sidebar button:hover, .sidebar button.active {
            background: #45A29E;
            color: #fff;
        }

        main {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            background: rgba(0, 0, 0, 0.5);
            transition: margin-left 0.3s ease;
        }

        .content {
            padding: 20px;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
        }

        .content h1 {
            color: #66FCF1;
            margin-bottom: 20px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
        }

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #1f2833;
            color: #66FCF1;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
            color: #333;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            main {
                margin-left: 0;
                width: 100%;
            }

            .toggle-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
    <div class="container">
        <div class="sidebar">
            <button onclick="location.href='dashboard.php'">Dashboard</button>
            <button onclick="location.href='issue-book.php'">Issue Book</button>
            <button onclick="location.href='return-book.php'">Return Book</button>
            <button onclick="location.href='book-report.php'" class="active">Book Report</button>
            <button onclick="location.href='logout.php'">Logout</button>
        </div>
        <main>
            <div class="content">
                <h1>Book Report</h1>
                <div class="table-container">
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
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['IssueId'] . "</td>";
                                    echo "<td>" . $row['StudentName'] . "</td>";
                                    echo "<td>" . $row['Title'] . "</td>";
                                    echo "<td>" . $row['IssueDate'] . "</td>";
                                    echo "<td>" . ($row['ReturnDate'] ? $row['ReturnDate'] : 'Not Returned') . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>No records found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('open');
        }
        
        document.querySelectorAll('.sidebar button').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.sidebar button').forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
            });
        });
    </script>
</body>
</html>
