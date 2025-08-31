<?php
require("Connection.php");
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login</title>
    <!-- Link to Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="admin_login.css">
</head>
<body>
    <div class="login-form">
        <h2>Admin login</h2>
        <form method="post">
            <div class="input-field">
                <i class="fas fa-user"></i>
                <input type="text" placeholder="Admin Name" name="AdminName" required>
            </div>
            <div class="input-field">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Password" name="AdminPassword" required>
            </div>
            <button type="submit" name="Signin">Sign In</button>
        </form>
    </div>

    <?php
    if (isset($_POST['Signin'])) {
        $adminName = mysqli_real_escape_string($con, $_POST['AdminName']);
        $adminPassword = mysqli_real_escape_string($con, $_POST['AdminPassword']);

        $query = "SELECT * FROM `admin_login` WHERE `Admin_Name`='$adminName' AND `Admin_Password`='$adminPassword'";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) == 1) {
            session_start();
            $_SESSION['AdminLoginId'] = $adminName;
            header("Location: admin_panel.php");
        } else {
            echo "<script>alert('Incorrect Password')</script>";
        }
    }
    ?>
</body>
</html>