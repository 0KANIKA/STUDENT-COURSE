<?php
session_start();
include 'db.php';

$fid = $_SESSION['faculty'];

$sql = "SELECT * FROM FACULTY WHERE F_ID='$fid'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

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

<div class="container">
    <h2>Faculty Profile</h2>

    <div class="card">
        <p><b>ID:</b> <?php echo $data['F_ID']; ?></p>
        <p><b>Name:</b> <?php echo $data['F_NAME']; ?></p>
        <p><b>Phone:</b> <?php echo $data['F_PHNO']; ?></p>
        <p><b>Gender:</b> <?php echo $data['F_GENDER']; ?></p>
        <p><b>Email:</b> <?php echo $data['F_MAIL']; ?></p>
    </div>
</div>

</body>
</html>