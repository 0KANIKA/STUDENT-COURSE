<?php
session_start();
include 'db.php';

$fid = $_SESSION['faculty'];
$cid = $_GET['cid'];

// ✅ Only check enrollments under this faculty
$check = "SELECT * FROM enrollments WHERE C_ID='$cid' AND F_ID='$fid'";
$res = mysqli_query($conn, $check);

if(mysqli_num_rows($res) > 0) {
    echo "<script>
            alert('Cannot remove course: students already enrolled under you');
            window.location.href='my_teaching.php';
          </script>";
    exit();
}

// Safe delete
$sql = "DELETE FROM teaches WHERE F_ID='$fid' AND C_ID='$cid'";

if(mysqli_query($conn, $sql)){
    echo "<script>
            alert('Course removed successfully');
            window.location.href='my_teaching.php';
          </script>";
} else {
    echo mysqli_error($conn);
}
?>