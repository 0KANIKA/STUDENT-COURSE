<?php
session_start();
include "db.php";

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$regno = $_SESSION['student'];

/* enrolled courses */
$courses = mysqli_query($conn, "
    SELECT C.C_ID, C.C_NAME
    FROM enrollments E
    JOIN course C ON E.C_ID = C.C_ID
    WHERE E.S_REGNO='$regno'
");

if (isset($_POST['submit'])) {

    $cid = $_POST['cid'];
    $fid = $_POST['fid'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    mysqli_query($conn, "
        INSERT INTO feedback (S_REGNO, C_ID, F_ID, RATING, COMMENT)
        VALUES ('$regno','$cid','$fid','$rating','$comment')
    ");

    echo "<script>
        alert('Feedback submitted anonymously!');
        window.location.href='student_dashboard.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Give Feedback</title>

<script>
function loadFaculty(courseId) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "get_faculty.php?cid=" + courseId, true);
    xhr.onload = function () {
        document.getElementById("faculty").innerHTML =
            "<option value=''>Select Faculty</option>" + this.responseText;
    };
    xhr.send();
}
</script>

<style>
body { font-family: Arial; background:#eef2f7; }

.box {
    width: 420px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
}
input, select, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}
button {
    width: 100%;
    padding: 12px;
    background: #10b981;
    border: none;
    color: white;
}
</style>
</head>

<body>

<div class="box">
<h2>Course Feedback</h2>

<form method="POST">

    <!-- COURSE -->
    <select name="cid" onchange="loadFaculty(this.value)" required>
        <option value="">Select Course</option>
        <?php while($c = mysqli_fetch_assoc($courses)) { ?>
            <option value="<?php echo $c['C_ID']; ?>">
                <?php echo $c['C_NAME']; ?>
            </option>
        <?php } ?>
    </select>

    <!-- FACULTY (DYNAMIC) -->
    <select name="fid" id="faculty" required>
        <option value="">Select Faculty</option>
    </select>

    <input type="number" name="rating" min="1" max="5" placeholder="Rating" required>

    <textarea name="comment" placeholder="Your feedback..." required></textarea>

    <button name="submit">Submit</button>

</form>
</div>

</body>
</html>