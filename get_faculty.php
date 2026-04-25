<?php
include "db.php";

$cid = $_GET['cid'];

$sql = "SELECT f.F_ID, f.F_NAME
        FROM faculty f
        JOIN teaches t ON f.F_ID = t.F_ID
        WHERE t.C_ID = '$cid'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value='{$row['F_ID']}'>{$row['F_NAME']}</option>";
}
?>