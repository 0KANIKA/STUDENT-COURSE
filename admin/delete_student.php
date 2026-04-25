<?php
session_start();
include '../db.php';

if (!isset($_GET['id'])) {
    die("Student ID missing.");
}

$id = $_GET['id'];

// 1️⃣ Delete all enrollments of this student
$delEnroll = "DELETE FROM enrollments WHERE S_REGNO='$id'";
if (!mysqli_query($conn, $delEnroll)) {
    die("Error deleting enrollments: " . mysqli_error($conn));
}

// 2️⃣ Delete the student
$delStudent = "DELETE FROM student WHERE S_REGNO='$id'";
if (mysqli_query($conn, $delStudent)) {
    echo "<script>
            alert('Student deleted successfully.');
            window.location.href='manage_students.php';
          </script>";
} else {
    die("Error deleting student: " . mysqli_error($conn));
}
?>