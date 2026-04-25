<?php
$conn = mysqli_connect("localhost", "root", "kanika123", "student_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>