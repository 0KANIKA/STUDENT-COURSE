<?php
session_start();
include '../db.php';

$result = mysqli_query($conn, "SELECT * FROM course");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<div class="container">
<h2>Manage Courses</h2>

<a href="add_course.php" class="btn">Add Course</a>

<div class="card-grid">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <p><b><?php echo $row['C_NAME']; ?></b></p>
        <p>ID: <?php echo $row['C_ID']; ?></p>

        <a href="delete_course.php?id=<?php echo $row['C_ID']; ?>" 
           class="btn" style="background:red;">Delete</a>
    </div>
<?php } ?>
</div>

</div>

</body>
</html>