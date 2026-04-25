<?php
session_start();
include "db.php";

if (!isset($_SESSION['faculty'])) {
    header("Location: faculty_login.php");
    exit();
}

$fid = $_SESSION['faculty'];

$sql = "SELECT f.*, c.C_NAME
        FROM feedback f
        JOIN course c ON f.C_ID = c.C_ID
        WHERE f.F_ID='$fid'
        ORDER BY f.CREATED_AT DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback View</title>

<style>
body {
    font-family: Arial;
    background: #eef2f7;
}

.container {
    padding: 40px;
}

.card {
    background: white;
    padding: 20px;
    margin: 15px auto;
    width: 60%;
    border-radius: 10px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="container">
<h2>Student Feedback</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <h3><?php echo $row['C_NAME']; ?></h3>
        <p>⭐ Rating: <?php echo $row['RATING']; ?>/5</p>
        <p><?php echo $row['COMMENT']; ?></p>
        <small><?php echo $row['CREATED_AT']; ?></small>
    </div>
<?php } ?>

</div>

</body>
</html>