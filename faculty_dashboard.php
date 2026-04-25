<?php
session_start();
if (!isset($_SESSION['faculty'])) {
    header("Location: faculty_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Faculty Dashboard</title>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">Faculty Panel</div>
    <ul class="nav-links">
        <li><a href="faculty_dashboard.php">Home</a></li>
        <li><a href="select_course.php">Assign Courses</a></li>
        <li><a href="my_teaching.php">My Courses</a></li>
        <li><a href="faculty_profile.php">Profile</a></li>
        <li><a href="index.php">Logout</a></li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="container">
    <h2>Welcome, Faculty</h2>

    <div class="card-grid">
        <div class="card">
            <h3>Assign Courses</h3>
            <p>Select courses you want to teach</p>
            <a href="select_course.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>My Courses</h3>
            <p>View courses you are teaching</p>
            <a href="my_teaching.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>Profile</h3>
            <p>View and update your details</p>
            <a href="faculty_profile.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>Student Feedback</h3>
            <p>View feedback about your courses</p>
            <a href="view_feedback.php" class="btn">Go</a>
        </div>
    </div>
</div>

</body>
</html>