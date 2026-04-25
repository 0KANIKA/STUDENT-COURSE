<?php
session_start();
include 'db.php';

$fid = $_SESSION['faculty'];

$sql = "SELECT S.FI_NAME, C.C_NAME
        FROM TEACHES T
        JOIN ENROLLMENTS E ON T.C_ID = E.C_ID
        JOIN STUDENT S ON E.S_REGNO = S.S_REGNO
        JOIN COURSE C ON C.C_ID = T.C_ID
        WHERE T.F_ID='$fid'";

$result = mysqli_query($conn, $sql);
?>

<h2>Students in Your Courses</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <p>
        <?php echo $row['FI_NAME']; ?> - 
        <?php echo $row['C_NAME']; ?>
    </p>
<?php } ?>