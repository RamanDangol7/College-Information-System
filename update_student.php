<?php
    session_start();
    if(!isset($_SESSION['AdminLoginId'])) {
        header("location: admin_login.php");
    }

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'test');
    if($conn->connect_error){
        die("Connection Failed: " . $conn->connect_error);
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $number = $_POST['number'];
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $number = $_POST['number'];

        $updateSql = "UPDATE resgistration SET firstName='$firstName', lastName='$lastName', gender='$gender', email='$email', number='$number' WHERE id='$id'";
        if ($conn->query($updateSql) === TRUE) {
            header("location: students.php");
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background-color: #204969;
            color: white;
        }
        .header h1 {
            flex-grow: 1;
            text-align: center;
        }
        .header form {
            margin: 0;
        }
        .header button {
            background-color: #f0f0f0;
            font-size: 16px;
            font-weight: 550;
            padding: 8px 12px;
            border: 2px solid black;
            border-radius: 5px;
            
        }
        .sidebar {
            width: 200px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #333;
            padding-top: 60px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            text-align: center;
        }
        .sidebar a:hover {
            background-color: #575757;
        }
        .main-content {
            margin-left: 200px;
            padding: 20px;
            margin-top: 40px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #204969;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
        form {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #204969;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Update Student - <?php echo $_SESSION['AdminLoginId']; ?></h1>
        <form method="POST" action="students.php">
            <button name="Logout">LOG OUT</button>
        </form>
    </div>

    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Student Database</a>
        <a href="courses.php">Courses</a>
        <a href="settings.php">Settings</a>
    </div>

    <div class="main-content">
        <h2>Update Student</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label for="firstName">First Name:</label>
            <input type="text" name="firstName" value="<?php echo $firstName; ?>" required>
            <label for="lastName">Last Name:</label>
            <input type="text" name="lastName" value="<?php echo $lastName; ?>" required>
            <label for="gender">Gender:</label>
            <input type="text" name="gender" value="<?php echo $gender; ?>" required>
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo $email; ?>" required>
            <label for="number">Phone Number:</label>
            <input type="number" name="number" value="<?php echo $number; ?>" required>
            <input type="submit" name="update" value="Update">
        </form>
    </div>
<!-- 
    <div class="footer">
        <p>&copy; 2024 Admin Panel. All rights reserved.</p>
    </div> -->

</body>
</html>
