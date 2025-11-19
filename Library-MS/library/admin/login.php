<?php
session_start();
include('../include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE UserName = '$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($password == $row['Password']) {
            $_SESSION['admin_id'] = $row['UserName'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>
<?php include('../include/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #1f2833f2, #0B0C10);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        main {
            background: rgba(0, 0, 0, -0.5);
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            margin: 0 0 20px 0;
            color: #66FCF1;
            font-size: 2.5em;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin-bottom: 8px;
            font-size: 1.1em;
            color: #fff;
            text-align: left;
            width: 100%;
        }

        input {
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #66FCF1;
            border-radius: 5px;
            background: #1f2833;
            color: #fff;
            font-size: 1em;
            outline: none;
            transition: border 0.3s, background 0.3s;
        }

        input:focus {
            border-color: #45A29E;
            background: #2b2d30;
        }

        button {
            padding: 15px 25px;
            border: none;
            border-radius: 5px;
            background: #66FCF1;
            color: #0B0C10;
            font-size: 1.2em;
            cursor: pointer;
            transition: background 0.3s, transform 0.3s;
        }

        button:hover {
            background: #45A29E;
            transform: scale(1.05);
        }

        .error {
            color: #FF4081;
            margin-top: 15px;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <main>
        <h2>Admin Login</h2>
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        </form>
    </main>
  
</body>
</html>
