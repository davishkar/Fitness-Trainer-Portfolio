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
                                Membership Status: Basic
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



            <!-- Upgrade Section -->
            <section class="upgrade">
                <h2>50% off on Premium Membership</h2>
                <p>Upgrade your plan to unlock advanced features.</p>
                <button>Upgrade</button>
            </section>

            <!-- Activity Tracking -->
            <section class="activity-section">
                <div class="activity-header">
                    <h2><i class="fas fa-running"></i> Track Your Daily Activities</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="activity-cards">
                    <div class="card">
                        <h5>Workout</h5>
                        <p>0 hrs</p>
                    </div>
                    <div class="card">
                        <h5>Calories</h5>
                        <p>1800 kcal</p>
                    </div>
                    <div class="card">
                        <h5>Steps</h5>
                        <p>7302 steps</p>
                    </div>
                </div>
            </section>
            <!-- To-Do List Section -->
            <div class="todo">
                <div id="header">
                    <h1 id="title">JUST DO IT.<div id="border"></div>
                    </h1>
                </div>

                <div id="form">
                    <form>
                        <input type="text" id="new-todo" placeholder="Add a new task...">
                        <button id="add-todo"><i class="fas fa-plus"></i></button>
                    </form>
                </div>

                <div id="todo-list">
                    <ul class="todo-list">
                        <!-- Todo items will be added here dynamically -->
                    </ul>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const newTodoInput = document.getElementById('new-todo');
                        const addTodoButton = document.getElementById('add-todo');
                        const todoList = document.getElementById('todo-list');

                        const MIN_TODOS = 1;
                        const MAX_TODOS = 999;

                        // Load todos from local storage
                        const todos = JSON.parse(localStorage.getItem('todos')) || [];

                        const renderTodos = () => {
                            todoList.innerHTML = '';
                            todos.forEach((todo, index) => {
                                const li = document.createElement('li');
                                li.textContent = todo;
                                const deleteButton = document.createElement('button');
                                const deleteIcon = document.createElement('i');
                                deleteIcon.className = 'fas fa-trash';
                                deleteButton.appendChild(deleteIcon);
                                deleteButton.addEventListener('click', () => {
                                    todos.splice(index, 1);
                                    localStorage.setItem('todos', JSON.stringify(todos));
                                    renderTodos();
                                });
                                li.appendChild(deleteButton);
                                todoList.appendChild(li);
                            });
                        };

                        addTodoButton.addEventListener('click', () => {
                            const newTodo = newTodoInput.value.trim();
                            if (newTodo !== '') {
                                if (todos.length < MAX_TODOS) {
                                    todos.push(newTodo);
                                    localStorage.setItem('todos', JSON.stringify(todos));
                                    renderTodos();
                                    newTodoInput.value = '';
                                } else {
                                    alert(`You can only have a maximum of ${MAX_TODOS} todos.`);
                                }
                            }
                        });

                        renderTodos();
                    });
                </script>
            </div>

            <!-- Goal Progress Section -->
            <section class="goal-progress text-center mb-4">
                <h2><i class="fas fa-chart-line"></i> Goal Progress</h2>
                <canvas id="goalChart"></canvas>
            </section>

            <!-- Include Chart.js -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



            <!-- Calendar Section -->
            <div class="calendar">
                <div class="timeline">
                    <div class="spacer"></div>
                    <div class="time-marker">9 AM</div>
                    <div class="time-marker">10 AM</div>
                    <div class="time-marker">11 AM</div>
                    <div class="time-marker">12 PM</div>
                    <div class="time-marker">1 PM</div>
                    <div class="time-marker">2 PM</div>
                    <div class="time-marker">3 PM</div>
                    <div class="time-marker">4 PM</div>
                    <div class="time-marker">5 PM</div>
                    <div class="time-marker">6 PM</div>
                </div>
                <div class="days">
                    <div class="day mon">
                        <div class="date">
                            <p class="date-num">9</p>
                            <p class="date-day">Mon</p>
                        </div>
                        <div class="events">
                            <div class="event start-2 end-5 strength-training">
                                <p class="title">Strength Training</p>
                                <p class="time">2 PM - 5 PM</p>
                            </div>
                        </div>
                    </div>
                    <div class="day tues">
                        <div class="date">
                            <p class="date-num">12</p>
                            <p class="date-day">Tues</p>
                        </div>
                        <div class="events">
                            <div class="event start-10 end-12 corporate-wellness">
                                <p class="title">Corporate Wellness</p>
                                <p class="time">10 AM - 12 PM</p>
                            </div>
                            <div class="event start-1 end-4 yoga-meditation">
                                <p class="title">Yoga & Meditation</p>
                                <p class="time">1 PM - 4 PM</p>
                            </div>
                        </div>
                    </div>
                    <div class="day wed">
                        <div class="date">
                            <p class="date-num">11</p>
                            <p class="date-day">Wed</p>
                        </div>
                        <div class="events">
                            <div class="event start-12 end-1 nutrition-workshop">
                                <p class="title">Nutrition Workshop</p>
                                <p class="time">11 AM - 12 PM</p>
                            </div>
                            <div class="event start-2 end-5 strength-training">
                                <p class="title">Strength Training</p>
                                <p class="time">2 PM - 5 PM</p>
                            </div>
                        </div>
                    </div>
                    <div class="day thurs">
                        <div class="date">
                            <p class="date-num">12</p>
                            <p class="date-day">Thurs</p>
                        </div>
                        <div class="events">
                            <div class="event start-10 end-12 corporate-wellness">
                                <p class="title">Corporate Wellness</p>
                                <p class="time">10 AM - 12 PM</p>
                            </div>
                            <div class="event start-1 end-4 yoga-meditation">
                                <p class="title">Yoga & Meditation</p>
                                <p class="time">1 PM - 4 PM</p>
                            </div>
                        </div>
                    </div>
                    <div class="day fri">
                        <div class="date">
                            <p class="date-num">13</p>
                            <p class="date-day">Fri</p>
                        </div>
                        <div class="events">
                        </div>
                    </div>
                </div>
            </div>



            <!-- Schedule & Goals -->
            <section class="schedule-goals">
                <div class="schedule">
                    <h2><i class="bi bi-calendar4-week"></i> My Schedule</h2>
                    <ul>
                        <li>Monday - Stretch (20 Pieces)</li>
                        <li>Tuesday - Back Stretch (10 Rounds)</li>
                        <li>Wednesday - Yoga (20 min)</li>
                    </ul>
                </div>
                <div class="goals">
                    <h2><i class="bi bi-check2-circle"></i> Goals</h2>
                    <ul>
                        <li>Running on Track - 4 Rounds</li>
                        <li>Push Ups - 50 Pieces</li>
                    </ul>
                </div>
            </section>

            <!-- Upgrade Section -->
            <section class="upgrade">
                <h2>50% off on Premium Membership</h2>
                <p>Unlock exclusive features for better tracking.</p>
                <button>Upgrade</button>
            </section>

        </main>
    </div>


    <!--script-->
    <script src="js/welcome.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>