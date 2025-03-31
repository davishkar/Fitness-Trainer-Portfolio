<?php
session_start();
include 'partials/_dbconnect.php';

$feedbackSubmitted = false;
$showError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $feedback = $_POST["feedback"];
    $feedbackType = $_POST["feedbackType"];
    $feedbackArea = $_POST["feedbackArea"];
    $includeScreenshot = isset($_POST["includeScreenshot"]) ? 1 : 0;

    // Handle file upload
    $screenshotPath = NULL;
    if ($includeScreenshot && isset($_FILES["screenshot"]) && $_FILES["screenshot"]["error"] == 0) {
        $targetDir = "uploads/"; // Create 'uploads' directory if not exists
        $fileName = basename($_FILES["screenshot"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Allowed file types
        $allowedTypes = ["jpg", "jpeg", "png", "gif"];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["screenshot"]["tmp_name"], $targetFilePath)) {
                $screenshotPath = $targetFilePath;
            } else {
                $showError = "File upload failed.";
            }
        } else {
            $showError = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    if (!empty($username) && !empty($feedback) && !empty($feedbackType) && !empty($feedbackArea)) {
        $sql = "INSERT INTO feedback (username, feedback, feedback_type, feedback_area, include_screenshot, screenshot_path) 
                VALUES ('$username', '$feedback', '$feedbackType', '$feedbackArea', '$includeScreenshot', '$screenshotPath')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $feedbackSubmitted = true;
        } else {
            $showError = "Error submitting feedback. Please try again.";
        }
    } else {
        $showError = "All fields are required.";
    }
}
?>



<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <!--favicon-->
    <link rel="icon" href="/images/favicon_io/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/welcome.css">
    <link rel="stylesheet" href="css/feedback.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;600&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp"
        rel="stylesheet">
    <!-- Google Font: Work Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Itim&family=Syne+Tactile&family=Zeyada&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">FITSAGA</div>
            <nav>
                <ul>
                    <li class="active"><i class="bi bi-house"></i><a href="/Fitness-Trainer-Portfolio/welcome.php"> Overview</a></li>
                    <li><a href="/Fitness-Trainer-Portfolio/Pages/Workout.html"><i class="fas fa-dumbbell"></i> Workout</li>
                    <li><a href="/Fitness-Trainer-Portfolio/Pages/Diet_plan.html"><i class="fas fa-utensils"></i> Diet Plan</li>
                    <li><a href="/Fitness-Trainer-Portfolio/Pages/Goals.html"><i class="bi bi-flag"></i> Goals</li>
                    <li><a href="/Fitness-Trainer-Portfolio/Pages/Schedule.html"><i class="bi bi-calendar"></i> My Schedule</li>
                    <li><a href="/Fitness-Trainer-Portfolio/Pages/Progress.html"><i class="bi bi-bar-chart"></i> Progress</li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="#"><i class="bi bi-question-circle"></i> Help</a>
                <a href="/Fitness-Trainer-Portfolio/feedback.php"><i class="bi bi-chat-left-text"></i> Feedback</a>
                <a href="/Fitness-Trainer-Portfolio/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>

        <div class="main-content">

            <h2 class="header">Feedback about FITSAGA</h2>
            <p class="text-center">Please provide as many details as you can. Feedback will be used to improve our services.</p>
            <div class="container mt-5">
                <?php
                if ($feedbackSubmitted) {
                    echo '<div class="alert alert-success text-center">Thank you for your feedback!</div>';
                }
                if ($showError) {
                    echo '<div class="alert alert-danger text-center">' . $showError . '</div>';
                }
                ?>
                <div class="feedback-form">
                    <form action="feedback.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Feedback Type:</label><br>
                            <input type="radio" id="suggest" name="feedbackType" value="Suggest" required> <label for="suggest">Suggest</label><br>
                            <input type="radio" id="like" name="feedbackType" value="Like" required> <label for="like">Like</label><br>
                            <input type="radio" id="dislike" name="feedbackType" value="Dislike" required> <label for="dislike">Dislike</label>
                        </div>

                        <div class="form-group">
                            <label>Select an area:</label><br>
                            <input type="radio" id="general" name="feedbackArea" value="General Feedback" required> <label for="general">General Feedback</label><br>
                            <input type="radio" id="points" name="feedbackArea" value="Training Issues" required> <label for="points">Training Issues</label><br>
                            <input type="radio" id="account" name="feedbackArea" value="Issues with Account" required> <label for="account">Issues with Account</label>
                        </div>

                        <div class="form-group">
                            <label for="feedback">Your Feedback</label>
                            <textarea class="form-control" id="feedback" name="feedback" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <input type="checkbox" id="includeScreenshot" name="includeScreenshot">
                            <label for="includeScreenshot">Include a Screenshot</label>
                            <input type="file" class="form-control-file" id="screenshot" name="screenshot">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Send</button>
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>

</html>