<?php
session_start();
include '../partials/_dbconnect.php'; 

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: .login.php");
    exit;
}

// Fetch all feedback records from the database
$sql = "SELECT * FROM feedback";
$result = $conn->query($sql);
$total_feedbacks = isset($result) ? $result->num_rows : 0;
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
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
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
                            <div>Admin</div>
                        </h3>
                    </div>
                </div>
                <script>
                    function menuToggle() {
                        const toggleMenu = document.querySelector('.menu');
                        toggleMenu.classList.toggle('active');
                    }
                </script>
            </header>

            <!-- Admin Dashboard - list of Registrations -->
            <section class="activity-section">
                <div class="activity-table">
                    <div class="card">
                        <h5><i class="fas fa-comment-alt"></i> User Feedback</h5>
                        <p><?php echo $total_feedbacks; ?> Feedback Entries</p>
                    </div>
                    <div class="dbtable">
                        <table border="1" width="100%">
                            <tr>
                                <?php
                                if ($result->num_rows > 0) {
                                    $fields = $result->fetch_fields();
                                    foreach ($fields as $field) {
                                        echo "<th>" . ucfirst($field->name) . "</th>";
                                    }
                                    echo "</tr>";

                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        foreach ($row as $value) {
                                            echo "<td>" . htmlspecialchars($value) . "</td>";
                                        }
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='100%'>No feedback records found</td></tr>";
                                }
                                $conn->close();
                                ?>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!--script-->
    <script src="../js/welcome.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>