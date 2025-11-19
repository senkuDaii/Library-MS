<?php
// Include database connection file
include('../include/conn.php');

// Initialize variables to hold form data and errors
$name = $class = $contactInfo = "";
$nameErr = $classErr = $contactInfoErr = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = mysqli_real_escape_string($conn, $_POST["name"]);
    }

    // Validate class
    if (empty($_POST["class"])) {
        $classErr = "Class is required";
    } else {
        $class = mysqli_real_escape_string($conn, $_POST["class"]);
    }

    // Validate contact information
    if (empty($_POST["contactInfo"])) {
        $contactInfoErr = "Contact information is required";
    } else {
        $contactInfo = mysqli_real_escape_string($conn, $_POST["contactInfo"]);
    }

    // If no errors, insert the data into the students table
    if (empty($nameErr) && empty($classErr) && empty($contactInfoErr)) {
        $sql = "INSERT INTO students (Name, Class, ContactInfo) VALUES ('$name', '$class', '$contactInfo')";
        
        if (mysqli_query($conn, $sql)) {
            echo "New student added successfully";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0B0C10;
            color: #66FCF1;
            display: flex;
            height: 100vh;
            margin: 0;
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

        .form-container {
            margin-left: 30%;
            background: #1f2833;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            width: 400px;
            align-self: center;
        }

        h2 {
            text-align: center;
            color: #66FCF1;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            color: #66FCF1;
        }

        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border: none;
            border-radius: 5px;
        }

        input[type="submit"] {
            background: #45A29E;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background: #66FCF1;
        }

        .error {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="form-container">
        <h2>Add Student</h2>
        <form method="POST" action="">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo $name; ?>">
            <span class="error"><?php echo $nameErr; ?></span>

            <label for="class">Class</label>
            <input type="text" id="class" name="class" value="<?php echo $class; ?>">
            <span class="error"><?php echo $classErr; ?></span>

            <label for="contactInfo">Contact Info</label>
            <input type="text" id="contactInfo" name="contactInfo" value="<?php echo $contactInfo; ?>">
            <span class="error"><?php echo $contactInfoErr; ?></span>

            <input type="submit" value="Add Student">
        </form>
    </div>
</body>
</html>
