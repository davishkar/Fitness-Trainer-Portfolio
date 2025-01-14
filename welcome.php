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
    <title>Gym Dashboard</title>
    <link rel="stylesheet" href="css/welcome.css">
</head>

<body>
    <header>
        <a href="#" class="header-link">
            <img src="./images/icon.png" alt="gym logo" class="logo">
            <span class="split-text"><span class="margin--right">SFitness</span>|<span class="margin--left">Dashboard</span></span>
        </a>
        <div class="profile-container">
           
            <div class="dropdown">
                <img src="https://res.cloudinary.com/dtrmjjphv/image/upload/v1704528713/4140061_kpyt1a.png" alt="profile" class="profile-picture" class="dropbtn">
                <div class="dropdown-content">
                    <a href="profile.php">Profile</a>
                    <a href="settings.php">Settings</a>
                    <a href="/Fitness-Trainer-Portfolio/logout.php">Logout</a>
                </div>
            </div>
        </div>
        
    </header>
    <div class="stats">
        <div class="greetings">
            <p class="greetings-heading">Hi  <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p class="small-text">Member Level: Gold</p>
            <button class="info-button small-text">i</button>
        </div>
        <div class="current-stats">
            <div class="points">
                <p class="points-value">15</p>
                <div class="point-info">
                    <p class="small-text nowrap-ellipsis">Workouts This Month</p>
                    <button class="info-button small-text">i</button>
                </div>
            </div>
            <div class="points">
                <p class="points-value">5</p>
                <div class="point-info">
                    <p class="nowrap-ellipsis small-text">Workouts This Week</p>
                    <button class="info-button small-text">i</button>
                </div>
            </div>
        </div>
    </div>

    <main>
        <nav>
            <ul>
                <li><a href="#" class="current-page nav-link">Dashboard</a></li>
                <li><a href="#" class="nav-link">Workouts</a></li>
                <li><a href="#" class="nav-link">Nutrition</a></li>
                <li><a href="#" class="nav-link">Progress</a></li>
            </ul>
        </nav>
        <!-- <div class="featured-event">
            <img src="./images/featured_workout.jpg" alt="Featured Workout">
            <div class="featured-event-main">
                <h3>Featured Workout</h3>
                <p>Join our special HIIT session this weekend!</p>
                <a href="#" class="white-link">Join Now ></a>
                <div class="streak-checkmarks">
                    <img src="images/completed-checkmark.svg" alt="checkmark" class="checkmark">
                    <img src="images/completed-checkmark.svg" alt="checkmark" class="checkmark">
                    <img src="images/completed-checkmark.svg" alt="checkmark" class="checkmark">
                    <img src="images/completed-checkmark.svg" alt="checkmark" class="checkmark">
                    <img src="images/completed-checkmark.svg" alt="checkmark" class="checkmark">
                </div>
            </div>
        </div> -->
        <h3 class="section-heading">Today's Activities</h3>
        <div class="activity-container">
            <div class="daily-activity">
                <div class="activity-points">
                    <img src="images/completed-checkmark.svg" alt="completed" class="checkmark">
                    <p>10</p>
                </div>
                <div class="activity">
                    <img src="./images/yoga.png" alt="yoga" class="activity-image">
                    <div class="activity-info">
                        <h3 class="activity-heading nowrap-ellipsis">Morning Yoga</h3>
                        <p class="activity-description">Start your day with a relaxing yoga session.</p>
                        <a href="#" class="activity-link">Join Now ></a>
                    </div>
                </div>
            </div>
            <div class="daily-activity">
                <div class="activity-points">
                    <img src="images/completed-checkmark.svg" alt="completed" class="checkmark">
                    <p>5</p>
                </div>
                <div class="activity">
                    <img src="./images/weight.png" alt="weightlifting" class="activity-image">
                    <div class="activity-info">
                        <h3 class="activity-heading">Weightlifting</h3>
                        <p class="activity-description">Build strength with our weightlifting program.</p>
                        <a href="#" class="activity-link">Join Now ></a>
                    </div>
                </div>
            </div>
            <div class="daily-activity">
                <div class="activity-points">
                    <img src="images/completed-checkmark.svg" alt="completed" class="checkmark">
                    <p>10</p>
                </div>
                <div class="activity">
                    <img src="./images/cardio.png" alt="cardio" class="activity-image">
                    <div class="activity-info">
                        <h3 class="activity-heading">Cardio Blast</h3>
                        <p class="activity-description">Get your heart pumping with our cardio workout.</p>
                        <a href="#" class="activity-link">Join Now ></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="milestones">
            <div class="goal">
                <div class="header-with-link">
                    <h3 class="section-heading">Your Goal</h3>
                    <a href="#">View Progress ></a>
                </div>
                <div class="reward-card">
                    <img src="./images/goal.png" alt="goal" class="reward-image">
                    <div class="reward-card-info">
                        <h3 class="reward-card-heading">Lose 5kg in 2 Months</h3>
                        <div class="progress-bar">
                            <span class="progress" style="width: 60%;"></span>
                        </div>
                        <p class="reward-card-status"><strong>3kg</strong>/5kg</p>
                        <a href="#" class="reward-card-link">Update Goal ></a>
                    </div>
                </div>
            </div>
            <div class="last-reward">
                <div class="header-with-link">
                    <h3 class="section-heading">Last Achievement</h3>
                </div>
                <div class="reward-card">
                    <img class="reward-image" src="./images/achievement.png" alt="achievement" class="reward-image">
                    <div class="reward-card-info">
                        <h3 class="reward-card-heading">Completed 30 Workouts</h3>
                        <p>Keep up the great work!</p>
                        <a href="#" class="reward-card-link">View Details ></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="header-with-link">
            <h3 class="section-heading">Suggested Workouts</h3>
            <a href="#">See All Workouts ></a>
        </div>
        <div class="suggested-rewards">
            <div class="reward-card column-card">
                <img class="suggested-rewards-image" src="./images/hiit.png" alt="HIIT workout">
                <div class="column-card-info">
                    <h3>HIIT Workout</h3>
                    <a href="#">Join Now ></a>
                </div>
            </div>
            <div class="reward-card column-card">
                <img class="suggested-rewards-image" src="./images/spinning.png" alt="Spinning class">
                <div class="column-card-info">
                    <h3>Spinning Class</h3>
                    <a href="#">Join Now ></a>
                </div>
            </div>
            <div class="reward-card column-card">
                <img class="suggested-rewards-image" src="./images/pilates.png" alt="Pilates class">
                <div class="column-card-info">
                    <h3>Pilates Class</h3>
                    <a href="#">Join Now ></a>
                </div>
            </div>
            <div class="reward-card column-card">
                <img class="suggested-rewards-image" src="./images/zumba.png" alt="Zumba class">
                <div class="column-card-info">
                    <h3>Zumba Class</h3>
                    <a href="#">Join Now ></a>
                </div>
            </div>
        </div> -->
    </main>
    <footer>
        <div class="help-link-container">
            <h3 class="section-heading">Help with Gym Membership</h3>
            <hr>
            <a href="#" class="help-link">Managing Your Membership</a>
            <a href="#" class="help-link">Booking Classes</a>
            <a href="#" class="help-link">Contact Support</a>
        </div>
        <div class="copyright">
            <div class="lang">
                <img src="./images/earth-asia-svgrepo-com.svg" alt="world" class="checkmark">
                <p>English(India)</p>
            </div>
            <div class="footer-link-container">
                <a href="#" class="footer-link">Privacy and Cookies</a>
                <a href="#" class="footer-link">Terms of Use</a>
                <a href="#" class="footer-link">Contact Us</a>
                <p>&#169; SFitness 2025</p>
            </div>
        </div>
    </footer>
</body>

</html>
