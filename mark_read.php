<?php
session_start();
include 'db.php';

$regno = $_SESSION['student'];
$nid = $_GET['nid'];

mysqli_query($conn, "
INSERT INTO notification_reads (N_ID, S_REGNO)
VALUES ('$nid', '$regno')
");

header("Location: student_dashboard.php");
?>