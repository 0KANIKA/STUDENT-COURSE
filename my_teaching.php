<?php
session_start();
include 'db.php';

$fid = $_SESSION['faculty'];

$sql = "SELECT C.C_ID, C.C_NAME, C.C_CREDITS
FROM teaches T
JOIN course C ON T.C_ID = C.C_ID
WHERE T.F_ID='$fid'";

$result = mysqli_query($conn, $sql);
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
    background:red;
    color:white;
    padding:8px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<h2>My Teaching</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="card">

<h3><?php echo $row['C_NAME']; ?></h3>
<p><b>Credits:</b> <?php echo $row['C_CREDITS']; ?></p>

<a class="btn"
href="remove_teaching.php?cid=<?php echo $row['C_ID']; ?>">
Remove</a>

</div>
<?php } ?>

</body>
</html>