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
        // Handle case where no contact information is found
        $address = "Address not available";
        $phone = "Phone number not available";
        $email = "Email not available";
    }

    // Close database connection
    $conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Whitefield International College - Contact</title>
    <link rel="stylesheet" type="text/css" href="project1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <section class="sub-header">
        <nav>
            <a href="p.html"><img src="whitefieldlogo.png"></a>
            <div class="nav-links">
                <ul>
                    <li><a href="project.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="course.php">Course</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </nav>
        <h1>Contact Us</h1>
    </section>

    <section class="location">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.0482781477413!2d85.30023631153105!3d27.715795625018632!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18f00f3c0d5b%3A0xbc339f591305532d!2sWhitefield%20International%20College!5e0!3m2!1sen!2snp!4v1719244723868!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section> 

    <section class="contact-us">
        <div class="row">
            <div class="contact-col">
                <div>
                    <i class="fa fa-home"></i>
                    <span>
                        <h5><?php echo $address; ?></h5>
                        <p>Khusibu, Kathmandu</p>
                    </span>
                </div>
                <div>
                    <i class="fa fa-phone"></i>
                    <span>
                        <h5><?php echo $phone; ?></h5>
                        <p>Sunday to Friday, 9AM to 4PM</p>
                    </span>
                </div>
                <div>
                    <i class="fa fa-envelope-o"></i>
                    <span>
                        <h5><?php echo $email; ?></h5>
                        <p>Email us your query</p>
                    </span>
                </div>
            </div>
            <div class="contact-col">
                <form action="" method="post">
                    <input type="text" name="name" placeholder="Enter your name" required>
                    <input type="email" name="email" placeholder="Enter Email Address" required>
                    <input type="text" name="subject" placeholder="Enter your subject" required>
                    <textarea rows="8" name="message" placeholder="Message" required></textarea>
                    <button type="submit" class="hero-btn red-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <section class="footer">
        <h4>About Us</h4>
        <p>IDENTIFY THE DIFFERENCE IN YOU!</p>
        <div class="icons">
            <p>Follow us</p>
            <i class="fa fa-facebook"></i>
            <i class="fa fa-twitter"></i>  
            <i class="fa fa-instagram"></i>
            <i class="fa fa-linkedin"></i>
        </div>
    </section>
</body>
</html>