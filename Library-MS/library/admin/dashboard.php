<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

        .toggle-btn {
            display: none;
            background: #1f2833;
            color: #66FCF1;
            border: none;
            font-size: 1.5em;
            padding: 10px 20px;
            cursor: pointer;
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1000;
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
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <button onclick="location.href='add-book.php'">ADD BOOK</button>
        <button onclick="location.href='book-report.php'">BOOK REPORT</button>
        <button onclick="location.href='book-requests.php'">BOOK REQUESTS</button>
        <button onclick="location.href='add-student.php'">ADD STUDENT</button>
        <button onclick="location.href='student-report.php'">STUDENT REPORT</button>
        <button onclick="location.href='logout.php'">LOGOUT</button>
    </div>
    <main>
        <h2>Admin Dashboard</h2>
        <div id="content" class="content">
            <!-- Content goes here -->
        </div>
    </main>
    <?php include('../include/footer.php'); ?>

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
