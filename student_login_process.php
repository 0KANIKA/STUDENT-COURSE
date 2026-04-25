<?php
session_start();
include 'db.php';

$regno = $_POST['regno'];
$password = $_POST['password'];

$sql = "SELECT S_PASSWORD FROM STUDENT WHERE S_REGNO='$regno'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row) {
    if (password_verify($password, $row['S_PASSWORD'])) {
        $_SESSION['student'] = $regno;
        header("Location: student_dashboard.php");
    } else {
        echo "Invalid Password";
    }
} else {
    echo "Student Not Found";
}
?>