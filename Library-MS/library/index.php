<?php include('include/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #fff;
            overflow: hidden;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: rgba(0, 0, 0, 0.7);
        }

        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .video-background video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        main {
            position: relative;
            z-index: 1;
            padding: 40px;
        }

        h2 {
            
            margin-bottom: 10px;
            font-family: 'Roboto', sans-serif;
            font-weight: 700;
            font-size: 4.3em;
            color: #66FCF1;
            margin: 0;
            margin-bottom: 30px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.8);
        }

        h4 {
            font-family: 'Roboto', sans-serif;
            font-weight: 700;
            font-size: 4.3em;
            color: #66FCF1;
            margin: 0;
            margin-bottom: 40px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.8);
        }

        .login-container {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .login-box {
            background: rgba(0, 0, 0, 0.7);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .login-box p {
            font-size: 1.8em;
            margin: 0;
        }

        .login-box a {
            color: whitesmoke;
            text-decoration: none;
            margin: 10px 0;
            font-weight: bold;
            transition: color 0.3s, transform 0.3s;
        }

        .login-box a:hover {
            color: #FF80AB;
            text-decoration: underline;
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <main>
        <h2>Welcome to the</h2>
        <h4>Library Management System</h4>
        <div class="login-container">
            <div class="login-box">
                <p><a href="user/login.php">User Login</a></p>
            </div>
            <div class="login-box">
                <p><a href="admin/login.php">Admin Login</a></p>
            </div>
        </div>
    </main>
    <div class="video-background">
        <video autoplay loop muted src="https://videos.pexels.com/video-files/6334474/6334474-uhd_4096_2160_25fps.mp4"></video>
    </div>
</body>
</html>
