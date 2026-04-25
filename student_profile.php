<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$regno = $_SESSION['student'];

// ✅ Get student details
$sql = "SELECT * FROM student WHERE S_REGNO='$regno'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

// ✅ Get total enrolled credits
$credit_sql = "
SELECT SUM(c.C_CREDITS) AS total_credits
FROM enrollments e
JOIN course c ON e.C_ID = c.C_ID
WHERE e.S_REGNO = '$regno'
";

$credit_result = mysqli_query($conn, $credit_sql);
$credit_data = mysqli_fetch_assoc($credit_result);
$total_credits = $credit_data['total_credits'] ?? 0;

// ✅ Get semester
$sem = $data['SEM'] ?? 0;

// ✅ Get max credits
$max_sql = "SELECT MAX_CREDITS FROM semester WHERE SEM='$sem'";
$max_result = mysqli_query($conn, $max_sql);
$max_data = mysqli_fetch_assoc($max_result);
$max_credits = $max_data['MAX_CREDITS'] ?? 20;

// ✅ Calculate %
$percentage = ($max_credits > 0) ? ($total_credits / $max_credits) * 100 : 0;
$percentage = min(100, $percentage);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Profile</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: #f4f6f9;
}

.navbar {
    background: #111827;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

.nav-links a {
    color: white;
    text-decoration: none;
}

.container {
    padding: 40px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 420px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* PROGRESS */
.progress-bar {
    width: 100%;
    background: #ddd;
    border-radius: 20px;
    overflow: hidden;
    margin-top: 10px;
}

.progress {
    height: 20px;
    background: linear-gradient(90deg, #10b981, #059669);
    width: <?php echo $percentage; ?>%;
    color: white;
    text-align: center;
    font-size: 12px;
}
</style>
</head>

<body>

<nav class="navbar">
    <div>Student Panel</div>
    <ul class="nav-links">
        <li><a href="student_dashboard.php">Home</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="my_courses.php">My Courses</a></li>
        <li><a href="index.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Student Profile</h2>

    <div class="card">
        <p><b>Name:</b>
        <?php echo $data['FI_NAME']." ".$data['M_NAME']." ".$data['L_NAME']; ?></p>

        <p><b>DOB:</b> <?php echo $data['S_DOB']; ?></p>
        <p><b>Gender:</b> <?php echo $data['S_GENDER']; ?></p>
        <p><b>Semester:</b> <?php echo $sem; ?></p>

        <p><b>Credits:</b> <?php echo $total_credits; ?> / <?php echo $max_credits; ?></p>

        <div class="progress-bar">
            <div class="progress">
                <?php echo round($percentage); ?>%
            </div>
        </div>
    </div>
</div>

</body>
</html>