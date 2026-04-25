<?php
session_start();
include '../db.php';

$result = mysqli_query($conn, "SELECT * FROM student");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Manage Students</h2>

<a href="add_student.php" class="btn">Add Student</a>

<div class="card-grid">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <p><b><?php echo $row['FI_NAME']; ?></b></p>
        <p>ID: <?php echo $row['S_REGNO']; ?></p>

        <a href="delete_student.php?id=<?php echo $row['S_REGNO']; ?>" 
           class="btn" style="background:red;">Delete</a>
    </div>
<?php } ?>
</div>

</div>

</body>
</html>