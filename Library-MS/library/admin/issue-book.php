<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];

    // Check if BookId and StudentId exist in their respective tables
    $book_check = $conn->prepare("SELECT COUNT(*) FROM books WHERE BookId = ?");
    $book_check->bind_param("i", $book_id);
    $book_check->execute();
    $book_check->bind_result($book_exists);
    $book_check->fetch();
    $book_check->close();

    $student_check = $conn->prepare("SELECT COUNT(*) FROM students WHERE StudentId = ?");
    $student_check->bind_param("i", $user_id);
    $student_check->execute();
    $student_check->bind_result($student_exists);
    $student_check->fetch();
    $student_check->close();

    if ($book_exists && $student_exists) {
        // Prepare and execute the insert statement
        $stmt = $conn->prepare("INSERT INTO issued_books (BookId, StudentId, IssueDate, ReturnDate) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $book_id, $user_id, $issue_date, $return_date);

        if ($stmt->execute()) {
            $success = "Book issued successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "Invalid Book ID or Student ID.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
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
    height: 100vh;
}

.container {
    display: flex;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

.sidebar {
    width: 250px;
    background: #0B0C10;
    padding: 20px;
    position: fixed;
    height: 62.5%;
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
    margin-bottom: 10px;
}

.sidebar button:hover, .sidebar button.active {
    background: #45A29E;
    color: #fff;
}

.form-container {
    margin-left: 290px; /* Adjust this value based on the sidebar width */
    padding: 20px;
    background: rgba(0, 0, 0, 0.8);
    border-radius: 10px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
    max-width: 400px;
    width: 100%;
    position: relative;
    z-index: 1;
}

h1 {
    color: #66FCF1;
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
}

input {
    width: calc(100% - 22px);
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #333;
    border-radius: 5px;
    background: #0B0C10;
    color: #66FCF1;
}

button {
    width: 100%;
    padding: 10px;
    background: #45A29E;
    border: none;
    color: #fff;
    font-size: 1.1em;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s;
}

button:hover {
    background: #66FCF1;
}

.message {
    margin-top: 10px;
    color: #66FCF1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        box-shadow: none;
    }

    .form-container {
        margin-left: 0;
        width: 100%;
    }
}

    </style>
</head>
<body>
<div class="container">
        <div class="sidebar">
            <button onclick="location.href='dashboard.php'">Dashboard</button>
            <button onclick="location.href='logout.php'">Logout</button>
        </div>
    <div class="form-container">
        <h1>Issue Book</h1>
        <form method="post" action="">
            <label for="user_id">User ID:</label>
            <input type="text" id="user_id" name="user_id" required>
            
            <label for="book_id">Book ID:</label>
            <input type="text" id="book_id" name="book_id" required>
            
            <label for="issue_date">Issue Date:</label>
            <input type="date" id="issue_date" name="issue_date" required>
            
            <label for="return_date">Return Date:</label>
            <input type="date" id="return_date" name="return_date" required>
            
            <button type="submit">Issue Book</button>
            
            <?php
            if (isset($success)) {
                echo "<div class='message'>$success</div>";
            }
            if (isset($error)) {
                echo "<div class='message'>$error</div>";
            }
            ?>
        </form>
    </div>
</body>
</html>
