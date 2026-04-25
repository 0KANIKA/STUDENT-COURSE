<?php
session_start();
include '../db.php';

$mail = $_POST['mail'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE A_MAIL='$mail'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row) {
    if (password_verify($password, $row['A_PASSWORD'])) {
        $_SESSION['admin'] = $row['A_ID'];
        header("Location: admin_dashboard.php");
    } else {
        echo "Invalid Password";
    }
} else {
    echo "Admin Not Found";
}
?>