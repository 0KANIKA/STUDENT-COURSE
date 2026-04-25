<?php
session_start();
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM course");
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { font-family:Poppins; background:#f3f6f9; }

.card {
    background:white;
    padding:20px;
    margin:15px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.btn {
    background:#2563eb;
    color:white;
    padding:8px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<h2>Select Course to Teach</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<div class="card">

<h3><?php echo $row['C_NAME']; ?></h3>
<p><b>Credits:</b> <?php echo $row['C_CREDITS']; ?></p>

<a class="btn"
href="assign_course.php?cid=<?php echo $row['C_ID']; ?>">
Assign</a>

</div>
<?php } ?>

</body>
</html>