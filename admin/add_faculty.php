<?php
include '../db.php';

if(isset($_POST['add'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $ph = $_POST['ph'];
    $gender = $_POST['gender'];
    $mail = $_POST['mail'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO faculty 
            (F_ID, F_NAME, F_PHNO, F_GENDER, F_MAIL, F_PASSWORD)
            VALUES('$id','$name','$ph','$gender','$mail','$pass')";

    mysqli_query($conn, $sql);

    header("Location: manage_faculty.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
<h2>Add Faculty</h2>

<form method="POST">
    <input type="text" name="id" placeholder="Faculty ID" required>
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="ph" placeholder="Phone" required>
    <input type="text" name="gender" placeholder="Gender" required>
    <input type="email" name="mail" placeholder="Email" required>
    <input type="password" name="pass" placeholder="Password" required>

    <button name="add">Add</button>
</form>
</div>

</body>
</html>