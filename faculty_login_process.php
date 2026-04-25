<?php
session_start();
include 'db.php';

$fid = $_POST['fid'];
$password = $_POST['password'];

$sql = "SELECT F_PASSWORD FROM FACULTY WHERE F_ID='$fid'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row) {
    if (password_verify($password, $row['F_PASSWORD'])) {
        $_SESSION['faculty'] = $fid;
        header("Location: faculty_dashboard.php");
        exit();
    } else {
        echo "Invalid Password";
    }
} else {
    echo "Faculty Not Found";
}
?>