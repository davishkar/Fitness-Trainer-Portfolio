<?php
$showMessage = false;
$showError = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'partials/_dbconnect.php';
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $sql = "INSERT INTO contact_us (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $sql)) {
        $showMessage = "Your message has been sent successfully!";
    } else {
        $showError = "Error: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="/images/favicon_io/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <title>Contact Us</title>
</head>

<body>
    <!-- Contact Header -->
    <section class="contact-header text-center py-4">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you!</p>
        <ul class="bread">
            <li><a href="/Fitness-Trainer-Portfolio/index.html">Home</a></li>
            <li><a href="/Fitness-Trainer-Portfolio/contact.php">Contact Us</a></li>
        </ul>
    </section>

    <?php
    if ($showMessage) {
        echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> ' . $showMessage . '
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div> ';
    }
    if ($showError) {
        echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> ' . $showError . '
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div> ';
    }
    ?>

    <div class="contact-container">
        <div class="contact-box">
            <form action="/Fitness-Trainer-Portfolio/contact.php" method="post">
                <div class="input-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
        <div class="col-md-5">
            <h3>Contact Information</h3>
            <div class="contact-info">
                <p><i class="bi bi-geo-alt-fill"></i> <strong>Address:</strong> AISW andheri, Mumbai</p>
                <p><i class="bi bi-telephone-fill"></i> <strong>Phone:</strong> +91 914 696 4882</p>
                <p><i class="bi bi-envelope-fill"></i> <strong>Email:</strong> info@fitsaga.com</p>
                <p><i class="bi bi-clock-fill"></i> <strong>Opening Hours:</strong> 6:00 AM - 11:00 PM (Monday - Sunday)</p>
            </div>
        </div>
    </div>
    </div>
    <!-- Google Map -->
    <div class="container my-4">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.671197657488!2d72.82786337446502!3d19.12230395059215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b62c948e4c3f%3A0x8a667a179b9f1db!2sOm%20Heera%20Panna%20Mall%2C%20Oshiwara%2C%20Andheri%20West%2C%20Mumbai%2C%20Maharashtra%20400102!5e0!3m2!1sen!2sin!4v1707544834567!5m2!1sen!2sin"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen
            loading="lazy">
        </iframe>
    </div>


    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
        crossorigin="anonymous"></script>
</body>

</html>