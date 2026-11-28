<?php
include 'db.php';

$message = "";

if (isset($_GET['success'])) {
    $message = "Your message has been submitted successfully!";
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $user_message = $_POST['message'];

    if ($name == "" || $email == "" || $phone == "" || $subject == "" || $user_message == "") {

        $message = "Please fill all fields.";

    } else {

        $query = "INSERT INTO contact_messages (name, email, phone, subject, message)
        VALUES ('$name', '$email', '$phone', '$subject', '$user_message')";

        if (mysqli_query($conn, $query)) {

            header("Location: contact.php?success=1");
            exit();

        } else {

            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us | Elegance Salon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">

    <div class="hero">
        <img src="images/contact.jpg" alt="Salon Interior">

        <div class="hero-text">
            <p class="small-heading">ELEGANCE SALON</p>
            <h1>Get In Touch</h1>
            <p>We would love to hear from you.</p>
        </div>
    </div>

    <div class="feedback-container">

        <h2>Contact Us</h2>
        <p>Have a question? Send us a message.</p>

        <?php
        if ($message != "") {
            echo "<p class='message'>$message</p>";
        }
        ?>

        <form method="POST">

            <label>Your Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Enter your phone number" required>

            <label>Subject</label>
            <input type="text" name="subject" placeholder="Enter subject" required>

            <label>Your Message</label>
            <textarea name="message" placeholder="Write your message..." required></textarea>

            <button type="submit" name="submit">
                Send Message
            </button>

        </form>

    </div>

</div>

</body>
</html>