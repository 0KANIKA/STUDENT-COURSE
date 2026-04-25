<?php
include '../db.php';

if(isset($_POST['add'])) {
    $id = $_POST['id'];
    $dept = $_POST['dept'];
    $name = $_POST['name'];
    $credits = $_POST['credits'];
    $seats = $_POST['seats'];

    $sql = "INSERT INTO course (C_ID, DEPT_ID, C_NAME, C_CREDITS, max_seats)
            VALUES('$id','$dept','$name','$credits','$seats')";

    mysqli_query($conn, $sql);

    header("Location: manage_courses.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Add Course</h2>

<form method="POST">
    <input type="text" name="id" placeholder="Course ID" required>
    <input type="text" name="dept" placeholder="Dept ID (CSE/ECE)" required>
    <input type="text" name="name" placeholder="Course Name" required>
    <input type="number" name="credits" placeholder="Credits" required>
    <input type="number" name="seats" placeholder="Max Seats" required>

    <button name="add">Add</button>
</form>
</div>

</body>
</html>