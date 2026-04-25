<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$regno = $_SESSION['student'];

/* =========================
   NOTIFICATION SYSTEM (NEW)
========================= */

$notif_q = mysqli_query($conn, "
SELECT * FROM notifications n
WHERE n.N_ID NOT IN (
    SELECT N_ID FROM notification_reads
    WHERE S_REGNO='$regno'
)
");

$has_notif = (mysqli_num_rows($notif_q) > 0);

/* =========================
   SEMESTER
========================= */

$sem_q = mysqli_query($conn, "SELECT SEM FROM student WHERE S_REGNO='$regno'");
$sem_row = mysqli_fetch_assoc($sem_q);
$sem = $sem_row['SEM'] ?? 0;

/* =========================
   MAX CREDITS
========================= */

$max_q = mysqli_query($conn, "SELECT MAX_CREDITS FROM semester WHERE SEM='$sem'");
$max_row = mysqli_fetch_assoc($max_q);
$max = $max_row['MAX_CREDITS'] ?? 20;

/* =========================
   CURRENT CREDITS
========================= */

$current_q = mysqli_query($conn, "
SELECT SUM(c.C_CREDITS) AS total
FROM enrollments e
JOIN course c ON e.C_ID = c.C_ID
WHERE e.S_REGNO='$regno'
");

$current_row = mysqli_fetch_assoc($current_q);
$current = $current_row['total'] ?? 0;

/* =========================
   CALCULATIONS
========================= */

$current = max(0, $current);
$max = max(1, $max);

$remaining = $max - $current;
$percent = ($current / $max) * 100;
$percent = min(100, $percent);

$display_percent = ($percent > 2) ? $percent : 5;

$color = "#10b981";
if ($percent >= 80) $color = "#f59e0b";
if ($percent >= 100) $color = "#ef4444";
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #eef2f7;
}

.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#111827;
    color:white;
    padding:15px 40px;
}

.nav-links {
    list-style:none;
    display:flex;
    gap:20px;
}

.nav-links a {
    color:white;
    text-decoration:none;
}

.container {
    padding:40px;
    text-align:center;
}

.card-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-top:30px;
}

.card {
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.btn {
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#10b981;
    color:white;
    border-radius:8px;
    text-decoration:none;
}

.progress {
    width:100%;
    background:#e5e7eb;
    border-radius:10px;
    height:15px;
    overflow:hidden;
}

.progress-bar {
    height:100%;
}

/* ======================
   POPUP (NEW)
====================== */

.popup {
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.6);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:999;
}

.popup-content {
    background:white;
    padding:25px;
    width:400px;
    border-radius:10px;
    text-align:center;
}
</style>
</head>

<body>

<!-- POPUP -->
<?php if ($has_notif) { ?>
<div class="popup" id="popup">
    <div class="popup-content">
        <h3>📢 Deadline Notice</h3>

        <?php while($row = mysqli_fetch_assoc($notif_q)) { ?>
            <p>
                <b><?php echo $row['TITLE']; ?></b><br>
                <?php echo $row['MESSAGE']; ?><br>
                <small>Deadline: <?php echo $row['DEADLINE']; ?></small>
            </p>

            <a class="btn" href="mark_read.php?nid=<?php echo $row['N_ID']; ?>">
                Mark as Read
            </a>

            <hr>
        <?php } ?>

        <button class="btn" onclick="document.getElementById('popup').style.display='none'">
            Close
        </button>
    </div>
</div>
<?php } ?>

<div class="navbar">
    <h2>Student Panel</h2>
    <ul class="nav-links">
        <li><a href="student_dashboard.php">Home</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="my_courses.php">My Courses</a></li>
        <li><a href="student_profile.php">Profile</a></li>
        <li><a href="index.php">Logout</a></li>
    </ul>
</div>

<div class="container">
    <h2>Welcome</h2>

    <div class="card-grid">

        <div class="card">
            <h3>Your Credits</h3>

            <p style="font-size:20px;">
                <b><?php echo $current; ?> / <?php echo $max; ?></b>
            </p>

            <div class="progress">
                <div class="progress-bar"
                     style="width: <?php echo $display_percent; ?>%; background: <?php echo $color; ?>;">
                </div>
            </div>

            <p>Remaining: <?php echo $remaining; ?> credits</p>
        </div>

        <div class="card">
            <h3>Courses</h3>
            <a href="courses.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>My Courses</h3>
            <a href="my_courses.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>Profile</h3>
            <a href="student_profile.php" class="btn">Go</a>
        </div>
        
        <div class="card">
        <h3>Feedback</h3>
        <p>Give feedback anonymously</p>
        <a href="give_feedback.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>View Feedback</h3>
            <p>See faculty feedback from students</p>
            <a href="view_feedback_student.php" class="btn">Go</a>
        </div>
    </div>
</div>

</body>
</html>