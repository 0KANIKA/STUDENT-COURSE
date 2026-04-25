<?php
session_start();
include("db.php");

$f_id = $_SESSION['faculty'];
$c_id = $_GET['cid'];

// Check duplicate
$check = "SELECT * FROM teaches WHERE F_ID='$f_id' AND C_ID='$c_id'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    echo "<script>
            alert('Already assigned to this course');
            window.location.href='select_course.php';
          </script>";
    exit();
}

// Insert
$sql = "INSERT INTO teaches (F_ID, C_ID) VALUES ('$f_id', '$c_id')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Course assigned successfully');
            window.location.href='my_teaching.php';
          </script>";
} else {
    echo mysqli_error($conn);
}
?>