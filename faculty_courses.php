<?php
session_start();
include 'db.php';

if (!isset($_SESSION['faculty'])) {
    header("Location: faculty_login.php");
}

$result = mysqli_query($conn, "SELECT * FROM COURSE");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<h2>Available Courses</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <p>
        <?php echo $row['C_NAME']; ?>
        <a href="assign_course.php?cid=<?php echo $row['C_ID']; ?>">Assign</a>
    </p>
<?php } ?>