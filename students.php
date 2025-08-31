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

    // Handling update request
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $number = $_POST['number'];

        $updateSql = "UPDATE resgistration SET firstName='$firstName', lastName='$lastName', gender='$gender', email='$email', number='$number' WHERE id='$id'";
        if ($conn->query($updateSql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }

    // Handling delete request
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $deleteSql = "DELETE FROM resgistration WHERE id='$id'";
        if ($conn->query($deleteSql) === TRUE) {
            echo "Record deleted successfully";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    }

    $sql = "SELECT * FROM resgistration";
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Database</title>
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
            margin-top: 60px;
        }
        .footer {
            width: 100%;
            background-color: #204969;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: absolute;
            bottom: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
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
        <h2>Student Database</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Actions</th>
            </tr>
            <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["firstName"] . "</td>";
                        echo "<td>" . $row["lastName"] . "</td>";
                        echo "<td>" . $row["gender"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["number"] . "</td>";
                        echo "<td>";
                        echo "<form method='POST' action='update_student.php' style='display:inline-block;'>";
                        echo "<input type='hidden' name='id' value='" . $row["id"] . "' />";
                        echo "<input type='hidden' name='firstName' value='" . $row["firstName"] . "' />";
                        echo "<input type='hidden' name='lastName' value='" . $row["lastName"] . "' />";
                        echo "<input type='hidden' name='gender' value='" . $row["gender"] . "' />";
                        echo "<input type='hidden' name='email' value='" . $row["email"] . "' />";
                        echo "<input type='hidden' name='number' value='" . $row["number"] . "' />";
                        echo "<input type='submit' name='edit' value='Edit' />";
                        echo "</form>";
                        echo "<form method='POST' style='display:inline-block;'>";
                        echo "<input type='hidden' name='id' value='" . $row["id"] . "' />";
                        echo "<input type='submit' name='delete' value='Delete' />";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No records found</td></tr>";
                }
                $conn->close();
            ?>
        </table>
    </div>

    <!-- <div class="footer">
        <p>&copy; 2024 Admin Panel. All rights reserved.</p>
    </div> -->

    <?php
        if(isset($_POST['Logout'])) {
            session_destroy();
            header("location: admin_login.php");
        }
    ?>

</body>
</html>
