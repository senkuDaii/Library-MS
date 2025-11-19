<?php
// Include database connection file
include('../include/conn.php');

// Initialize variables to hold student data
$students = array();

// Fetch student data from the database
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $students[] = $row;
    }
} else {
    echo "Error: " . mysqli_error($conn);
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete_sql = "DELETE FROM students WHERE StudentId = $delete_id";
    if (mysqli_query($conn, $delete_sql)) {
        echo "Student deleted successfully";
        // Refresh the page to reflect changes
        header("Location: student-report.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0B0C10;
            color: #66FCF1;
            display: flex;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }

        .sidebar {
            background: #1f2833;
            padding: 20px;
            width: 250px;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5);
        }

        .sidebar h2 {
            text-align: center;
            color: #66FCF1;
            margin-bottom: 20px;
        }

        .sidebar a {
            text-decoration: none;
            color: #66FCF1;
            padding: 20px 0;
            display: block;
            text-align: center;
            border-radius: 5px;
            background: #0B0C10;
            transition: background 0.3s;
            margin: 10px;
        }

        .sidebar a:hover {
            background: #45A29E;
        }

        .content {
            margin-left: 20%;
            padding: 20px;
            flex: 1;
            background: #1f2833;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        h2 {
            text-align: center;
            color: #66FCF1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #66FCF1;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background: #0B0C10;
        }

        tr:nth-child(even) {
            background: #1f2833;
        }

        a.delete {
            color: red;
            text-decoration: none;
        }

        a.delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="add-student.php">Add Student</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h2>Student Report</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Contact Info</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['StudentId']); ?></td>
                            <td><?php echo htmlspecialchars($student['Name']); ?></td>
                            <td><?php echo htmlspecialchars($student['Class']); ?></td>
                            <td><?php echo htmlspecialchars($student['ContactInfo']); ?></td>
                            <td>
                                <a href="edit-student.php?id=<?php echo htmlspecialchars($student['StudentId']); ?>">Edit</a> |
                                <a class="delete" href="?delete_id=<?php echo htmlspecialchars($student['StudentId']); ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No students found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
