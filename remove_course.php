<?php
session_start();
include "db.php";

if (!isset($_SESSION['student'])) die("Login required");

$student_id = $_SESSION['student'];

// ✅ Get course id safely
if (isset($_POST['cid'])) {
    $course_id = $_POST['cid'];
} elseif (isset($_GET['cid'])) {
    $course_id = $_GET['cid'];
} else {
    die("Course ID missing.");
}

// ✅ OPTIONAL: faculty id (not required anymore)
$faculty_id = $_POST['fid'] ?? $_GET['fid'] ?? null;


// ✅ DELETE (remove based only on course)
$query = "
DELETE FROM enrollments
WHERE S_REGNO='$student_id'
AND C_ID='$course_id'
";

$result = mysqli_query($conn, $query);

if($result){
    echo "<script>
    alert('Course removed successfully');
    window.location='my_courses.php';
    </script>";
} else {
    echo "<script>
    alert('Error removing course');
    window.location='my_courses.php';
    </script>";
}
?>