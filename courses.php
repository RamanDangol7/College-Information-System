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

// Handling add request
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $addSql = "INSERT INTO courses (title, description) VALUES ('$title', '$description')";
    if ($conn->query($addSql) === TRUE) {
        echo "New course added successfully";
    } else {
        echo "Error adding course: " . $conn->error;
    }
}

// Handling update request
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $updateSql = "UPDATE courses SET title='$title', description='$description' WHERE id='$id'";
    if ($conn->query($updateSql) === TRUE) {
        echo "Course updated successfully";
    } else {
        echo "Error updating course: " . $conn->error;
    }
}

// Handling delete request
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $deleteSql = "DELETE FROM courses WHERE id='$id'";
    if ($conn->query($deleteSql) === TRUE) {
        echo "Course deleted successfully";
    } else {
        echo "Error deleting course: " . $conn->error;
    }
}

// Fetching courses
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Courses</title>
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
            margin-left: 220px; /* Adjusted to accommodate sidebar width */
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        form {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"], button {
            background-color: #204969;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button {
            background-color: #f0f0f0;
            font-size: 16px;
            font-weight: 550;
            padding: 8px 12px;
            border: 2px solid black;
            border-radius: 5px;
            margin-left: 10px;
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
        <a href="dashboard.php">Dashboard</a>
        <a href="students.php">Student Database</a>
        <a href="courses.php">Courses</a>
        <a href="admin_contact.php">Contacts</a>
    </div>

    <div class="main-content">
        <h2>Courses</h2>
        <form method="POST" action="">
            <label for="title">Course Title:</label>
            <input type="text" name="title" required>
            <label for="description">Course Description:</label>
            <textarea name="description" required></textarea>
            <input type="submit" name="add" value="Add Course">
        </form>

        <h2>Manage Courses</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["title"] . "</td>";
                    echo "<td>" . $row["description"] . "</td>";
                    echo "<td>";
                    echo "<form method='POST' style='display:inline-block;'>";
                    echo "<input type='hidden' name='id' value='" . $row["id"] . "' />";
                    echo "<input type='submit' name='edit' value='Edit'>";
                    echo "</form>";
                    echo "<form method='POST' style='display:inline-block;'>";
                    echo "<input type='hidden' name='id' value='" . $row["id"] . "' />";
                    echo "<input type='submit' name='delete' value='Delete'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";

                    // Display edit form conditionally
                    if (isset($_POST['edit']) && $_POST['id'] == $row["id"]) {
                        echo "<tr>";
                        echo "<td colspan='4'>";
                        echo "<form method='POST' action=''>";
                        echo "<input type='hidden' name='id' value='" . $row["id"] . "' />";
                        echo "<label for='title'>Course Title:</label>";
                        echo "<input type='text' name='title' value='" . $row["title"] . "' required>";
                        echo "<label for='description'>Course Description:</label>";
                        echo "<textarea name='description' required>" . $row["description"] . "</textarea>";
                        echo "<input type='submit' name='update' value='Update Course'>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='4'>No courses found</td></tr>";
            }
            ?>
        </table>
    </div>

    <?php
    if(isset($_POST['Logout'])) {
        session_destroy();
        header("location: admin_login.php");
    }
    ?>
</body>
</html>