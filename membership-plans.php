<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FITSAGA Dashboard</title>
    <!--favicon-->
    <link rel="icon" href="/images/favicon_io/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="css/welcome.css">
    <link rel="stylesheet" href="css/membership-plans.css">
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



        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <h1 style="color: #fff;">
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </h1>
                <div class="search-bar">
                    <input type="search" placeholder="Search">
                    <button class="search-btn">
                        <span class="material-icons">search</span>
                    </button>
                </div>
                <div class="action">
                    <div class="profile" onclick="menuToggle();">
                        <img src="https://res.cloudinary.com/dtrmjjphv/image/upload/v1704528514/4140048_jlv2th.png" alt="User Profile">
                    </div>

                    <div class="menu">
                        <h3>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                            <div>
                                Membership Status: Free
                            </div>
                        </h3>
                        <ul>
                            <li>
                                <span class="material-icons icons-size">person</span>
                                <a href="/Fitness-Trainer-Portfolio/profile-overview.php">Profile Overview</a>
                            </li>
                            <li>
                                <span class="material-icons icons-size">edit</span>
                                <a href="/Fitness-Trainer-Portfolio/update-account.php">Update Account Details</a>
                            </li>
                            <li>
                                <span class="material-icons icons-size">bar_chart</span>
                                <a href="#">Progress Analytics<i class="bi bi-lock"></i></a>
                            </li>
                            <li>
                                <span class="material-icons icons-size">fitness_center</span>
                                <a href="#">Saved Workouts<i class="bi bi-lock"></i></a>
                            </li>
                            <li>
                                <span class="material-icons icons-size">payment</span>
                                <a href="/Fitness-Trainer-Portfolio/payment.php">Billing & Payments</a>
                            </li>
                            <li>
                                <span class="material-icons icons-size">workspace_premium</span>
                                <a href="/Fitness-Trainer-Portfolio/membership-plans.php">Membership Plans</a>
                            </li>
                        </ul>

                    </div>
                </div>
                <script>
                    function menuToggle() {
                        const toggleMenu = document.querySelector('.menu');
                        toggleMenu.classList.toggle('active');
                    }
                </script>
            </header>
            <!-- Active Membership Plan -->
            <div class="membership-status">
                <h2>Active Membership Plan</h2>
                <div class="pricing-card" data-aos="fade-right">
                    <h3>Basic Plan</h3>
                    <p class="price"><span>$</span>10<span>/month</span></p>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Access to Gym Equipment</li>
                        <li><i class="fas fa-check-circle"></i> Group Training Sessions</li>
                        <li><i class="fas fa-times-circle unavailable"></i> Personal Trainer</li>
                        <li><i class="fas fa-times-circle unavailable"></i> Diet Plan</li>
                    </ul>
                </div>
            </div>
            <!-- Membership Plans -->
            <section class="pricing" id="pricing">
                <div class="pricing-header" data-aos="fade-up">
                    <h2>Our Membership Plans</h2>
                    <p>Choose the best plan that fits your needs and start your fitness journey today!</p>
                </div>
                <div class="pricing-container">
                    <div class="pricing-card" data-aos="fade-right">
                        <h3>Basic Plan</h3>
                        <p class="price"><span>$</span>10<span>/month</span></p>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Access to Gym Equipment</li>
                            <li><i class="fas fa-check-circle"></i> Group Training Sessions</li>
                            <li><i class="fas fa-times-circle"></i> Personal Trainer</li>
                            <li><i class="fas fa-times-circle"></i> Diet Plan</li>
                        </ul>
                        <a href="/Fitness-Trainer-Portfolio/payment.php" class="pri-button">Upgrade</a>
                    </div>
                    <div class="pricing-card highlighted" data-aos="fade-up">
                        <h3 style="color: #fff;">Standard Plan</h3>
                        <p class="price"><span>$</span>49<span>/month</span></p>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Access to Gym Equipment</li>
                            <li><i class="fas fa-check-circle"></i> Group Training Sessions</li>
                            <li><i class="fas fa-check-circle"></i> Personal Trainer</li>
                            <li><i class="fas fa-times-circle"></i> Diet Plan</li>
                        </ul>
                        <a href="/Fitness-Trainer-Portfolio/payment.php" class="pri-button">Upgrade</a>
                    </div>
                    <div class="pricing-card" data-aos="fade-left">
                        <h3>Premium Plan</h3>
                        <p class="price"><span>$</span>79<span>/month</span></p>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Access to Gym Equipment</li>
                            <li><i class="fas fa-check-circle"></i> Group Training Sessions</li>
                            <li><i class="fas fa-check-circle"></i> Personal Trainer</li>
                            <li><i class="fas fa-check-circle"></i> Customized Diet Plan</li>
                        </ul>
                        <a href="/Fitness-Trainer-Portfolio/payment.php" class="pri-button">Upgrade</a>
                    </div>
                </div>
            </section>



        </main>
    </div>


    <!--script-->
    <script src="js/welcome.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>