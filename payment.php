<?php
session_start();
include 'partials/_dbconnect.php';

error_log("Form submitted once.", 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $plan = mysqli_real_escape_string($conn, $_POST['Plan']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    if ($payment_method == 'select') {
        die("Please select a valid payment method.");
    }

    
    if ($payment_method == 'card') {
        $cardholder_name = mysqli_real_escape_string($conn, $_POST['cardholder_name']);
        $card_number = mysqli_real_escape_string($conn, $_POST['card_number']);
        $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
        $cvv = mysqli_real_escape_string($conn, $_POST['cvv']);

        $query = "INSERT INTO payments (username, email, plan, payment_method, cardholder_name, card_number, expiry_date, cvv) 
                 VALUES ('$username', '$email', '$plan', '$payment_method', '$cardholder_name', '$card_number', '$expiry_date', '$cvv')";
    } else {
        $upi_id = mysqli_real_escape_string($conn, $_POST['upi_id']);

        $query = "INSERT INTO payments (username, email, plan, payment_method, upi_id) 
                 VALUES ('$username', '$email', '$plan', '$payment_method', '$upi_id')";
    }

    
    $result = mysqli_query($conn, $query);

    if ($result) {
        $login = true;
        $showError = "";
        header("Location: success.php");
        exit();
    } else {
        $login = false;
        $showError = "Payment Failed! Try Again. Error: " . mysqli_error($conn);
    }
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
    <link rel="stylesheet" href="css/payment.css">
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
            <main class="payment-wrapper">
                <h2 style="border-radius: 10px; background-color: #f0f0f0; padding: 10px;">Payment Details</h2>
                <section class="content-area">
                    <article class="left-section">
                        <div class="form-box">
                            <form action="/Fitness-Trainer-Portfolio/payment.php" method="POST">

                                <div class="form-row">
                                    <div class="form-column">
                                        <h3>Billing Information</h3>
                                        <label for="username">Username</label>
                                        <input type="text" class="form-control" id="username" name="username"
                                            value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>" required>

                                        <label for="email-address"><i class="fa fa-envelope"></i> Email</label>
                                        <input type="email" id="email-address" name="email" placeholder="john@example.com" required>

                                        <label for="Plan">Choose a Membership Plan:</label>
                                        <select id="Plan" name="Plan">
                                            <option value="Basic">Basic Plan - $10/month</option>
                                            <option value="Standard">Standard Plan - $49/month</option>
                                            <option value="Premium">Premium Plan - $79/month</option>
                                        </select>
                                        <h3>Payment Details</h3>
                                        <select id="payment_method" name="payment_method">
                                            <option value="select">Select Payment Method</option>
                                            <option value="card">Card</option>
                                            <option value="upi">UPI</option>
                                        </select>


                                        <!-- Card Payment Fields -->
                                        <div id="card_fields" style="display: none;">
                                            <input type="text" name="cardholder_name" id="cardholder_name" placeholder="Cardholder Name">
                                            <input type="text" name="card_number" id="card_number" placeholder="Card Number">
                                            <input type="text" name="expiry_date" id="expiry_date" placeholder="Expiry Date (YYYY-MM)">
                                            <input type="text" name="cvv" id="cvv" placeholder="CVV">
                                        </div>

                                        <!-- UPI Payment Fields -->
                                        <div id="upi_fields" style="display: none;">
                                            <input type="text" name="upi_id" id="upi_id" placeholder="UPI ID">
                                        </div>


                                        <label>Accepted Cards</label>
                                        <div class="icon-section">
                                            <i class="fa-brands fa-cc-visa"></i>
                                            <i class="fa-brands fa-cc-amex"></i>
                                            <i class="fa-brands fa-cc-mastercard"></i>
                                            <i class="fa-brands fa-cc-discover"></i>
                                        </div>

                                        <label>
                                            <input type="checkbox" name="same_address" checked> Payment details have been confirmed as correct.
                                        </label>

                                        <button type="submit" class="confirm-btn" id="submitBtn">Proceed to Payment</button>
                            </form>
                            <?php
                            if (isset($login) && $login) {
                                echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Payment Successful
    </div> ';
                            }
                            if (isset($showError) && $showError) {
                                echo ' <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> ' . $showError . '
         <button type="button" class="close" data-dismiss="alert" aria-label="Close">
             <span aria-hidden="true">×</span>
         </button>
    </div> ';
                            }
                            ?>
                        </div>
                    </article>
                </section>
            </main>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const paymentMethod = document.getElementById("payment_method");
                    const cardFields = document.getElementById("card_fields");
                    const upiFields = document.getElementById("upi_fields");

                    function toggleFields() {
                        if (paymentMethod.value === "card") {
                            cardFields.style.display = "block";
                            upiFields.style.display = "none";
                            document.getElementById("upi_id").value = ""; // Clear UPI field
                        } else if (paymentMethod.value === "upi") {
                            cardFields.style.display = "none";
                            upiFields.style.display = "block";
                            document.getElementById("cardholder_name").value = "";
                            document.getElementById("card_number").value = "";
                            document.getElementById("expiry_date").value = "";
                            document.getElementById("cvv").value = "";
                        } else {
                            // If "Select" is chosen, hide both
                            cardFields.style.display = "none";
                            upiFields.style.display = "none";
                        }
                    }

                    // Run when dropdown value changes
                    paymentMethod.addEventListener("change", toggleFields);

                    // Run once at start in case of preselected value
                    toggleFields();
                });
            </script>



    </div>
    <!--script-->
    <script src="js/welcome.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>