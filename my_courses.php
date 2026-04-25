<?php
session_start();
include "db.php";

if (!isset($_SESSION['student'])) die("Login required");

$regno = $_SESSION['student'];

$sql = "SELECT 
C.C_ID, C.C_NAME, C.C_CREDITS,
COALESCE(F.F_NAME,'Not Assigned') AS F_NAME
FROM enrollments E
JOIN course C ON E.C_ID = C.C_ID
LEFT JOIN faculty F ON E.F_ID = F.F_ID
WHERE E.S_REGNO='$regno'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Courses</title>

<style>
body {
    font-family:'Poppins',sans-serif;
    background:#f3f6f9;
    margin:0;
}

.container {
    padding:40px;
}

.card {
    background:white;
    padding:20px;
    margin:15px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover {
    transform:translateY(-5px);
}

.btn {
    background:red;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">
<h2>My Courses</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="card">

<h3><?php echo $row['C_NAME']; ?></h3>
<p><b>Credits:</b> <?php echo $row['C_CREDITS']; ?></p>
<p><b>Faculty:</b> <?php echo $row['F_NAME']; ?></p>

<a class="btn"
href="remove_course.php?cid=<?php echo $row['C_ID']; ?>">
Remove</a>

</div>
<?php } ?>

</div>
</body>
</html>