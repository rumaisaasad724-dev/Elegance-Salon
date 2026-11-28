<?php
include 'db.php';

$message = "";

if (isset($_GET['success'])) {
    $message = "Thank you for your feedback!";
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];

    if ($name == "" || $email == "" || $feedback == "") {

        $message = "Please fill all fields.";

    } else {

        $query = "INSERT INTO reviews (name, email, message)
        VALUES ('$name', '$email', '$feedback')";

        if (mysqli_query($conn, $query)) {

            header("Location: feedback.php?success=1");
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
    <title>Feedback | Elegance Salon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">

    <div class="hero">
        <img src="images/feedback.jpg" alt="Beauty Salon">

        <div class="hero-text">
            <p class="small-heading">ELEGANCE SALON</p>
            <h1>Share Your Experience</h1>
            <p>Your opinion matters to us.</p>
        </div>
    </div>

    <div class="feedback-container">

        <h2>Submit Your Feedback</h2>
        <p>Help us make your experience better.</p>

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

            <label>Your Feedback</label>
            <textarea name="feedback" placeholder="Write your feedback..." required></textarea>

            <button type="submit" name="submit">
                Submit Feedback
            </button>

        </form>

    </div>

</div>

</body>
</html>