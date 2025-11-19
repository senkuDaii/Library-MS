<?php
session_start();
include('../include/conn.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $isbn = $_POST['isbn'];
    $publication_year = $_POST['publication_year'];
    $copies_available = $_POST['copies_available'];

    $query = "INSERT INTO books (Title, AuthorId, ISBN, PublicationYear, CopiesAvailable) VALUES ('$title', '$author_id', '$isbn', '$publication_year', '$copies_available')";
    if (mysqli_query($conn, $query)) {
        $success = "Book added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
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

        .content p {
            margin: 0 0 10px;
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
            transition: background 0.3s;
        }

        form button:hover {
            background: #66FCF1;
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
    <div class="container">
        <div class="sidebar">
            <button onclick="location.href='dashboard.php'">Dashboard</button>
            <button onclick="location.href='add-book.php'" class="active">Add Book</button>
            <button onclick="location.href='manage-books.php'">Manage Books</button>
            <button onclick="location.href='logout.php'">Logout</button>
        </div>
        <main>
            <div class="content">
                <h1>Add Book</h1>
                <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
                <form method="post" action="">
                    <label for="title">Title:</label>
                    <input type="text" id="title" name="title" required>
                    
                    <label for="author_id">Author ID:</label>
                    <input type="number" id="author_id" name="author_id" required>
                    
                    <label for="isbn">ISBN:</label>
                    <input type="text" id="isbn" name="isbn">
                    
                    <label for="publication_year">Publication Year:</label>
                    <input type="number" id="publication_year" name="publication_year">
                    
                    <label for="copies_available">Copies Available:</label>
                    <input type="number" id="copies_available" name="copies_available">
                    
                    <button type="submit">Add Book</button>
                </form>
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
