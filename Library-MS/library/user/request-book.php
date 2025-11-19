<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $book_title = $_POST['book_title'];
    $author = $_POST['author'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO book_requests (user_id, book_title, author, reason) VALUES ('$user_id', '$book_title', '$author', '$reason')";

    if ($conn->query($sql) === TRUE) {
        $success = "Book request submitted successfully!";
    } else {
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch books and their authors for the dropdown
$book_sql = "SELECT books.BookId, books.Title, authors.AuthorId, authors.AuthorName 
             FROM books 
             JOIN authors ON books.AuthorId = authors.AuthorId";
$book_result = $conn->query($book_sql);

$books = [];
while ($row = $book_result->fetch_assoc()) {
    $books[] = $row;
}

// Fetch all authors for the author dropdown
$author_sql = "SELECT AuthorId, AuthorName FROM authors";
$author_result = $conn->query($author_sql);

$authors = [];
while ($row = $author_result->fetch_assoc()) {
    $authors[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Book</title>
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
            color: #555;
        }
        form input, form textarea, form select {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
        }
        form button {
            background: #4FE6DB;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        form button:hover {
            background: #45a049;
        }
        #author_subheading {
            font-weight: normal;
            color: #777;
            margin-bottom: 16px;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const books = <?php echo json_encode($books); ?>;
            const bookSelect = document.getElementById('book_title');
            const authorSelect = document.getElementById('author');
            const authorSubheading = document.getElementById('author_subheading');

            // Populate authors dropdown
            const authors = <?php echo json_encode($authors); ?>;
            authors.forEach(author => {
                const authorOption = document.createElement('option');
                authorOption.value = author.AuthorName;
                authorOption.textContent = author.AuthorName;
                authorSelect.appendChild(authorOption);
            });

            bookSelect.addEventListener('change', function() {
                const selectedBook = books.find(book => book.Title === bookSelect.value);
                authorSelect.value = ''; // Reset the author dropdown
                if (selectedBook) {
                    authorSelect.value = selectedBook.AuthorName;
                    authorSubheading.textContent = `Author: ${selectedBook.AuthorName}`;
                } else {
                    authorSubheading.textContent = '';
                }
            });
        });
    </script>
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
            <h1>Request a Book</h1>
            <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form method="post" action="">
                <label for="book_title">Book Title:</label>
                <select id="book_title" name="book_title" required>
                    <option value="">Select Book</option>
                    <?php foreach ($books as $book) { ?>
                        <option value="<?php echo $book['Title']; ?>"><?php echo $book['Title']; ?></option>
                    <?php } ?>
                </select>
                <p id="author_subheading"></p>
                <label for="author">Author:</label>
                <select id="author" name="author" required>
                    <option value="">Select Author</option>
                </select>
                <label for="reason">Reason for Request:</label>
                <textarea id="reason" name="reason" required></textarea>
                <button type="submit">Submit Request</button>
            </form>
        </div>
    </div>
</body>
</html>
