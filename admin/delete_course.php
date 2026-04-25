<?php
include '../db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM course WHERE C_ID='$id'");

header("Location: manage_courses.php");
?>