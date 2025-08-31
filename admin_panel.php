<?php
    session_start();
    if(!isset($_SESSION['AdminLoginId'])) {
        header("location: admin_login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 20px;
            background-color: #204969;
            color: white;
            position: relative;
        }
        .header h1 {
            flex: 1;
            text-align: center;
            margin: 0;
        }
        .header form {
            position: absolute;
            right: 20px;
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
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #204969;
            color: white;
            text-align: center;
            padding: 10px 0;
            height:6%;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Welcome to ADMIN PANEL - <?php echo $_SESSION['AdminLoginId']; ?></h1>
        <form method="POST">
            <button name="Logout">LOG OUT</button>
        </form>
    </div>

    <div class="sidebar">
        <a href="#">Dashboard</a>
        <a href="students.php">Student Database</a>
        <a href="courses.php">Courses</a>
        <a href="admin_contact.php">Contacts</a>
    </div>

    <div class="main-content">
        <h2>Dashboard</h2>
        <p>Here you can manage the student database, courses, and settings.</p>
    </div>

    <div class="footer">
        <p>&copy; 2024 Admin Panel. All rights reserved.</p>
    </div>

    <?php
        if(isset($_POST['Logout'])) {
            session_destroy();
            header("location: admin_login.php");
        }
    ?>

</body>
</html>
