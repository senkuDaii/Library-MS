<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

// Fetch book requests along with student names
$sql = "SELECT br.id AS RequestId, br.book_title AS BookTitle, s.Name AS StudentName, br.request_date AS RequestDate, 
               CASE 
                   WHEN br.approved = 1 THEN 'Approved'
                   WHEN br.approved = 0 THEN 'Pending'
                   ELSE 'Rejected'
               END AS Status
        FROM book_requests br
        INNER JOIN students s ON br.user_id = s.StudentId"; 

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Requests</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #1f2833, #0B0C10);
            color: #fff;
            display: flex;
            overflow: hidden;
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

        .sidebar h2 {
            color: #66FCF1;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
            font-size: 2em;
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
            transition: background 0.3s, color 0.3s, transform 0.3s;
            position: relative;
        }

        .sidebar button::before {
            content: '';
            position: absolute;
            width: 5px;
            height: 100%;
            background: #66FCF1;
            top: 0;
            left: 0;
            transform: scaleY(0);
            transition: transform 0.3s;
        }

        .sidebar button:hover::before, .sidebar button.active::before {
            transform: scaleY(1);
        }

        .sidebar button:hover, .sidebar button.active {
            background: #45A29E;
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar button:not(:last-child) {
            margin-bottom: 10px;
        }

        main {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            background: rgba(0, 0, 0, 0.5);
            transition: margin-left 0.3s ease;
        }

        h2 {
            margin: 0;
            color: #66FCF1;
            font-size: 2.5em;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
            text-align: center;
        }

        .content {
            padding: 20px;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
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

        td a {
            color: #66FCF1;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            background: #1f2833;
            transition: background 0.3s, color 0.3s;
        }

        td a:hover {
            background: #45A29E;
            color: #fff;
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

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <button onclick="location.href='add-book.php'">ADD BOOK</button>
        <button onclick="location.href='book-report.php'">BOOK REPORT</button>
        <button onclick="location.href='book-requests.php'" class="active">BOOK REQUESTS</button>
        <button onclick="location.href='add-student.php'">ADD STUDENT</button>
        <button onclick="location.href='student-report.php'">STUDENT REPORT</button>
        <button onclick="location.href='issue-book.php'">ISSUE BOOK</button>
        <button onclick="location.href='issue-report.php'">ISSUE REPORT</button>
        <button onclick="location.href='logout.php'">LOGOUT</button>
    </div>
    <main>
        <h2>Book Requests</h2>
        <div id="content" class="content">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Book Title</th>
                            <th>Student Name</th>
                            <th>Request Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['RequestId'] . "</td>";
                                echo "<td>" . $row['BookTitle'] . "</td>";
                                echo "<td>" . $row['StudentName'] . "</td>";
                                echo "<td>" . $row['RequestDate'] . "</td>";
                                echo "<td>" . $row['Status'] . "</td>";
                                echo "<td>";
                                if ($row['Status'] == 'Pending') {
                                    echo "<a href='approve_request.php?id=" . $row['RequestId'] . "'>Approve</a> ";
                                    echo "<a href='reject_request.php?id=" . $row['RequestId'] . "'>Reject</a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No requests found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
