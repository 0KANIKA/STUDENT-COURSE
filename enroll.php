<?php
session_start();
include "db.php";

if (!isset($_SESSION['student'])) {
    die("Login required");
}

if (!isset($_POST['cid']) || !isset($_POST['fid'])) {
    die("Missing data");
}

$student_id = $_SESSION['student'];
$course_id = $_POST['cid'];
$faculty_id = $_POST['fid'];

/* =========================
   1. CHECK DUPLICATE ENROLLMENT
========================= */
$check = mysqli_query($conn, "
SELECT * FROM enrollments
WHERE S_REGNO='$student_id' 
AND C_ID='$course_id'
");

if (mysqli_num_rows($check) > 0) {
    echo "<script>
    alert('Already enrolled in this course');
    window.location='courses.php';
    </script>";
    exit();
}

/* =========================
   2. SEAT LIMIT CHECK 🔥
========================= */
$seat_q = mysqli_query($conn, "
SELECT max_seats FROM course
WHERE C_ID='$course_id'
");

$seat_row = mysqli_fetch_assoc($seat_q);
$max_seats = $seat_row['max_seats'] ?? 0;

$count_q = mysqli_query($conn, "
SELECT COUNT(*) AS total 
FROM enrollments 
WHERE C_ID='$course_id'
");

$count_row = mysqli_fetch_assoc($count_q);
$current_students = $count_row['total'];

if ($max_seats > 0 && $current_students >= $max_seats) {
    echo "<script>
    alert('Course is FULL. No seats available.');
    window.location='courses.php';
    </script>";
    exit();
}

/* =========================
   3. GET STUDENT SEMESTER
========================= */
$sem_q = mysqli_query($conn, "
SELECT SEM FROM student 
WHERE S_REGNO='$student_id'
");

$sem_row = mysqli_fetch_assoc($sem_q);
$sem = $sem_row['SEM'] ?? 0;

/* =========================
   4. MAX CREDITS
========================= */
$max_q = mysqli_query($conn, "
SELECT MAX_CREDITS FROM semester 
WHERE SEM='$sem'
");

$max_row = mysqli_fetch_assoc($max_q);
$max_credits = $max_row['MAX_CREDITS'] ?? 20;

/* =========================
   5. CURRENT CREDITS
========================= */
$current_q = mysqli_query($conn, "
SELECT SUM(C.C_CREDITS) AS total
FROM enrollments E
JOIN course C ON E.C_ID = C.C_ID
WHERE E.S_REGNO='$student_id'
");

$current_row = mysqli_fetch_assoc($current_q);
$current_credits = $current_row['total'] ?? 0;

/* =========================
   6. NEW COURSE CREDITS
========================= */
$new_q = mysqli_query($conn, "
SELECT C_CREDITS FROM course 
WHERE C_ID='$course_id'
");

$new_row = mysqli_fetch_assoc($new_q);
$new_credits = $new_row['C_CREDITS'] ?? 0;

/* =========================
   7. CREDIT LIMIT CHECK
========================= */
if (($current_credits + $new_credits) > $max_credits) {
    echo "<script>
    alert('Credit limit exceeded! Max allowed: $max_credits');
    window.location='courses.php';
    </script>";
    exit();
}

/* =========================
   8. INSERT ENROLLMENT
========================= */
$insert = mysqli_query($conn, "
INSERT INTO enrollments (S_REGNO, C_ID, F_ID)
VALUES ('$student_id','$course_id','$faculty_id')
");

if ($insert) {
    echo "<script>
    alert('Enrollment successful!');
    window.location='my_courses.php';
    </script>";
} else {
    echo "<script>
    alert('Error while enrolling');
    window.location='courses.php';
    </script>";
}
?>