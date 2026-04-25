<?php
session_start();
include '../db.php';

$result = mysqli_query($conn, "SELECT * FROM faculty");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
</head>

<body>
<div class="container">
<h2>Manage Faculty</h2>

<a href="add_faculty.php" class="btn">Add Faculty</a>

<div class="card-grid">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <p><b><?php echo $row['F_NAME']; ?></b></p>
        <p>ID: <?php echo $row['F_ID']; ?></p>

        <a href="delete_faculty.php?id=<?php echo $row['F_ID']; ?>" 
        class="btn" style="background:red;">Delete</a>
    </div>
<?php } ?>
</div>
</div>
</body>
</html>