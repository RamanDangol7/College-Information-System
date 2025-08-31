<?php
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'test');
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // Fetch contact information
    $sql = "SELECT * FROM contact_info";
    $result = $conn->query($sql);

    // Check if there is data to display
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $address = $row['address'];
        $phone = $row['phone'];
        $email = $row['email'];
    } else {
        // Initialize variables if no data exists
        $address = "";
        $phone = "";
        $email = "";
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];

        // Update or insert data based on whether it exists
        if ($result->num_rows > 0) {
            // Update existing record
            $updateSql = "UPDATE contact_info SET address='$address', phone='$phone', email='$email' WHERE id=1";
            if ($conn->query($updateSql) === TRUE) {
                echo "Record updated successfully";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            // Insert new record (assuming `id` is auto_incremented)
            $insertSql = "INSERT INTO contact_info (address, phone, email) VALUES ('$address', '$phone', '$email')";
            if ($conn->query($insertSql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $insertSql . "<br>" . $conn->error;
            }
        }
    }

    // Close database connection
    $conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Contact Information</title>
    <link rel="stylesheet" type="text/css" href="../admin_styles.css">
    <!-- Include any necessary CSS styles -->

    <style>
        /* Inline styles for this page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }

        form {
            max-width: 600px;
            margin: 0 auto;
        }

        label {
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
        }

        input[type=text] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            float: right;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Contact Information - Admin Panel</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label for="address">Address:</label><br>
            <input type="text" id="address" name="address" value="<?php echo $address; ?>"><br><br>
            <label for="phone">Phone:</label><br>
            <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>"><br><br>
            <label for="email">Email:</label><br>
            <input type="text" id="email" name="email" value="<?php echo $email; ?>"><br><br>
            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>