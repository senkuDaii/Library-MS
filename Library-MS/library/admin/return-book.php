<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $user_id = $_POST['user_id'];
    $return_date = $_POST['return_date'];

    $sql = "UPDATE issued_books SET return_date='$return_date' WHERE book_id='$book_id' AND user_id='$user_id' AND return_date IS NULL";
    
    if ($conn->query($sql) === TRUE) {
        $success = "Book returned successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book</title>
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

        .container {
            display: flex;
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
        }

        .success {
            color: #4CAF50;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .error {
            color: #f44336;
            font-weight: bold;
            margin-bottom: 16px;
        }

        form label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #66FCF1;
        }

        form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
            background: #fff;
            color: #333;
        }

        form button {
            background: #45A29E;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }

        form button:hover {
            background: #66FCF1;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
            }

            main {
                margin-left: 0;
                padding: 20px;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <button onclick="location.href='dashboard.php'">Dashboard</button>
            <button onclick="location.href='issue-book.php'">Issue Book</button>
            <button onclick="location.href='return-book.php'" class="active">Return Book</button>
            <button onclick="location.href='book-report.php'">Book Report</button>
            <button onclick="location.href='logout.php'">Logout</button>
        </div>
        <main>
            <div class="content">
                <h1>Return Book</h1>
                <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
                <form method="post" action="">
                    <label for="user_id">User ID:</label>
                    <input type="text" id="user_id" name="user_id" required>
                    
                    <label for="book_id">Book ID:</label>
                    <input type="text" id="book_id" name="book_id" required>
                    
                    <label for="return_date">Return Date:</label>
                    <input type="date" id="return_date" name="return_date" required>
                    
                    <button type="submit">Return Book</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
