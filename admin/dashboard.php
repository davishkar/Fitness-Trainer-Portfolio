<?php
session_start();
include '../partials/_dbconnect.php'; 

// Fetch total users (registrations)
$result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$total_users = $result->fetch_assoc()['total_users'] ?? 0;

// Fetch total contact inquiries
$result = $conn->query("SELECT COUNT(*) AS total_contacts FROM contact_us");
$total_contacts = $result->fetch_assoc()['total_contacts'] ?? 0;

// Fetch total payments
$result = $conn->query("SELECT COUNT(*) AS total_payments FROM payments");
$total_payments = $result->fetch_assoc()['total_payments'] ?? 0;

// Fetch total feedback
$result = $conn->query("SELECT COUNT(*) AS total_feedback FROM feedback");
$total_feedback = $result->fetch_assoc()['total_feedback'] ?? 0;


// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: .login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FITSAGA Admin Dashboard</title>
    <!--favicon-->
    <link rel="icon" href="../images/favicon_io/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/welcome.css">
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
                    <li class="active"><i class="fas fa-home"></i><a href="/Fitness-Trainer-Portfolio/admin/dashboard.php"> Overview</a></li>
                    <li><i class="fas fa-user-plus"></i><a href="/Fitness-Trainer-Portfolio/admin/manage_registration.php"> Registration</a></li>
                    <li><i class="fas fa-envelope"></i><a href="/Fitness-Trainer-Portfolio/admin/manage_contact_us.php"> Contact Us</a></li>
                    <li><i class="fas fa-credit-card"></i><a href="/Fitness-Trainer-Portfolio/admin/manage_payments.php"> Payments</a></li>
                    <li><i class="fas fa-comment-alt"></i><a href="/Fitness-Trainer-Portfolio/admin/manage_feedback.php"> Feedback</a></li>
                </ul>

            </nav>
            <div class="sidebar-footer">
                <a href="#"><i class="bi bi-question-circle"></i> Help</a>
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
                                Admin
                            </div>
                        </h3>
                        <!-- <ul>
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
                        </ul> -->

                    </div>
                </div>
                <script>
                    function menuToggle() {
                        const toggleMenu = document.querySelector('.menu');
                        toggleMenu.classList.toggle('active');
                    }
                </script>
            </header>




            <!-- Admin Dashboard - Activity Tracking -->
            <section class="activity-section">
                <div class="activity-header">
                    <h2><i class="fas fa-chart-line"></i> Admin Dashboard Overview</h2>
                    <p>Monitor user registrations, inquiries, payments, and feedback.</p>
                </div>

                <div class="activity-cards">
                    <div class="card">
                        <h5><i class="fas fa-user-plus"></i> New Registrations</h5>
                        <p><?php echo $total_users; ?> Users</p>
                    </div>
                    <div class="card">
                        <h5><i class="fas fa-envelope"></i> Contact Inquiries</h5>
                        <p><?php echo $total_contacts; ?> Messages</p>
                    </div>
                    <div class="card">
                        <h5><i class="fas fa-dollar-sign"></i> Total Payments</h5>
                        <p><?php echo $total_payments; ?>Users</p>
                    </div>
                    <div class="card">
                        <h5><i class="fas fa-comment"></i> Feedback Received</h5>
                        <p><?php echo $total_feedback; ?> Reviews</p>
                    </div>
                </div>
            </section>

          
            </section>

        </main>
    </div>


    <!--script-->
    <script src="../js/welcome.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>