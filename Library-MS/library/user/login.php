<?php
session_start();
include('../include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password === $row['password']) { 
        
            $_SESSION['user_id'] = $row['id'];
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
    <title>User Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #fff;
            background: #070A14EB;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        main {
            background: rgba(14, 13, 13, 30);
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            margin: 0 0 20px 0;
            color: #66FCF1;
            font-size: 2.5em;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-size: 1.2em;
            color: #fff;
            text-align: left;
        }

        input {
            padding: 10px;
            margin-bottom: 20px;
            border: none;
            border-radius: 5px;
            background: #1f2833;
            color: white;
            font-size: 1em;
            outline: none;
            transition: background 0.3s, box-shadow 0.3s;
        }

        input:focus {
            background: #45A29E;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
        }

        button {
            padding: 15px;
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
        }
    </style>
</head>
<body>
    <main>
        <h2>User Login</h2>
        <form method="post" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        </form>
    </main>
    <?php include('../include/footer.php'); ?>
</body>
</html>
