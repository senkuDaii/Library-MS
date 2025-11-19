<?php
// Include the database connection file
include('../include/conn.php');

// Fetch books from the database
$query = "SELECT * FROM books";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #1f2833, #0B0C10);
            color: #fff;
            display: flex;
   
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

        .content table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            color: #333;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        .content table th, .content table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .content table th {
            background: #1f2833;
            color: #66FCF1;
        }

        .content table tr:hover {
            background: #f1f1f1;
        }

        .content .btn {
            padding: 8px 16px;
            margin: 0 4px;
            color: #fff;
            background: #45A29E;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .content .btn:hover {
            background: #66FCF1;
        }

        .success, .error {
            font-weight: bold;
            margin-bottom: 16px;
        }

        .success {
            color: #4CAF50;
        }

        .error {
            color: #f44336;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
    <script>
        function editBook(bookId) {
            // Fetch book data using AJAX
            fetch('get-book-details.php?book_id=' + bookId)
                .then(response => response.json())
                .then(data => {
                    // Populate the edit form
                    document.getElementById('editBookId').value = data.BookId;
                    document.getElementById('editTitle').value = data.Title;
                    document.getElementById('editAuthorId').value = data.AuthorId;
                    document.getElementById('editISBN').value = data.ISBN;
                    document.getElementById('editPublicationYear').value = data.PublicationYear;
                    document.getElementById('editCopiesAvailable').value = data.CopiesAvailable;
                    
                    // Show the modal
                    document.getElementById('editModal').style.display = 'block';
                });
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <!-- Add other sidebar buttons here -->
        <button onclick="window.location.href='add-book.php'">Return to Add Book</button>
        <button onclick="window.location.href='dashboard.php'">Return to Dashboard</button>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
    <main>
        <div class="content">
            <h1>Manage Books</h1>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author ID</th>
                        <th>ISBN</th>
                        <th>Publication Year</th>
                        <th>Copies Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['Title'] . "</td>";
                            echo "<td>" . $row['AuthorId'] . "</td>";
                            echo "<td>" . $row['ISBN'] . "</td>";
                            echo "<td>" . $row['PublicationYear'] . "</td>";
                            echo "<td>" . $row['CopiesAvailable'] . "</td>";
                            echo "<td>
                                <button class='btn' onclick=\"editBook(" . $row['BookId'] . ")\">Edit</button>
                                <form method='post' action='delete-book.php' style='display:inline;'>
                                    <input type='hidden' name='book_id' value='" . $row['BookId'] . "'>
                                    <button type='submit' class='btn' onclick='return confirm(\"Are you sure you want to delete this book?\")'>Delete</button>
                                </form>
                            </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No books found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <!-- Edit Form Modal -->
            <div id="editModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <h2>Edit Book</h2>
                    <form method="post" action="edit-book.php">
                        <input type="hidden" id="editBookId" name="book_id">
                        
                        <label for="editTitle">Title:</label>
                        <input type="text" id="editTitle" name="title" required><br><br>
                        
                        <label for="editAuthorId">Author ID:</label>
                        <input type="number" id="editAuthorId" name="author_id" required><br><br>
                        
                        <label for="editISBN">ISBN:</label>
                        <input type="text" id="editISBN" name="isbn"><br><br>
                        
                        <label for="editPublicationYear">Publication Year:</label>
                        <input type="number" id="editPublicationYear" name="publication_year"><br><br>
                        
                        <label for="editCopiesAvailable">Copies Available:</label>
                        <input type="number" id="editCopiesAvailable" name="copies_available"><br><br>
                        
                        <button type="submit" class="btn">Update Book</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
