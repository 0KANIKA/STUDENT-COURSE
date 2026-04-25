<?php
session_start();
include "db.php";

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$regno = $_SESSION['student'];

/* Only enrolled courses */
$courses = mysqli_query($conn, "
    SELECT C.C_ID, C.C_NAME
    FROM enrollments E
    JOIN course C ON E.C_ID = C.C_ID
    WHERE E.S_REGNO='$regno'
");

$feedback = null;

if (isset($_GET['cid']) && isset($_GET['fid'])) {

    $cid = $_GET['cid'];
    $fid = $_GET['fid'];

    $feedback = mysqli_query($conn, "
        SELECT f.*, c.C_NAME, fa.F_NAME
        FROM feedback f
        JOIN course c ON f.C_ID = c.C_ID
        JOIN faculty fa ON f.F_ID = fa.F_ID
        WHERE f.C_ID='$cid' AND f.F_ID='$fid'
        ORDER BY f.CREATED_AT DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Feedback</title>

<style>
body {
    font-family: Arial;
    background: #eef2f7;
}

.box {
    width: 800px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

.card {
    padding: 15px;
    margin: 10px 0;
    border-left: 5px solid #10b981;
    background: #f9fafb;
}

select {
    width: 48%;
    padding: 10px;
    margin: 10px 1%;
}
</style>

<script>
function loadFaculty(cid) {
    window.location.href = "view_feedback_student.php?cid=" + cid;
}
</script>

</head>

<body>

<div class="box">

<h2>View Faculty Feedback</h2>

<!-- COURSE SELECT -->
<form method="GET">
    <select name="cid" onchange="this.form.submit()" required>
        <option value="">Select Course</option>
        <?php while($c = mysqli_fetch_assoc($courses)) { ?>
            <option value="<?php echo $c['C_ID']; ?>"
                <?php if(isset($_GET['cid']) && $_GET['cid']==$c['C_ID']) echo "selected"; ?>>
                <?php echo $c['C_NAME']; ?>
            </option>
        <?php } ?>
    </select>
</form>

<?php
/* Show faculty list for selected course */
if (isset($_GET['cid'])) {

    $cid = $_GET['cid'];

    $fac = mysqli_query($conn, "
        SELECT DISTINCT f.F_ID, f.F_NAME
        FROM teaches t
        JOIN faculty f ON t.F_ID = f.F_ID
        WHERE t.C_ID='$cid'
    ");

    echo "<form method='GET'>";
    echo "<input type='hidden' name='cid' value='$cid'>";

    echo "<select name='fid' onchange='this.form.submit()' required>";
    echo "<option value=''>Select Faculty</option>";

    while ($f = mysqli_fetch_assoc($fac)) {
        $selected = (isset($_GET['fid']) && $_GET['fid'] == $f['F_ID']) ? "selected" : "";
        echo "<option value='{$f['F_ID']}' $selected>{$f['F_NAME']}</option>";
    }

    echo "</select>";
    echo "</form>";
}
?>

<hr>

<?php if ($feedback) { ?>
    <h3>Feedback Results</h3>

    <?php while ($row = mysqli_fetch_assoc($feedback)) { ?>
        <div class="card">
            <b>Course:</b> <?php echo $row['C_NAME']; ?><br>
            <b>Faculty:</b> <?php echo $row['F_NAME']; ?><br>
            ⭐ Rating: <?php echo $row['RATING']; ?>/5<br>
            <p><?php echo $row['COMMENT']; ?></p>
            <small><?php echo $row['CREATED_AT']; ?></small>
        </div>
    <?php } ?>
<?php } ?>

</div>

</body>
</html>