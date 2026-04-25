<?php
include '../db.php';

$error = '';
$success = '';

if(isset($_POST['add'])){
    $regno = trim($_POST['regno']);
    $fname = trim($_POST['fname']);
    $mname = trim($_POST['mname']);
    $lname = trim($_POST['lname']);
    $dob = $_POST['dob'];
    $gender = trim($_POST['gender']);
    $fid = $_POST['fid'];
    $sem = $_POST['sem'];
    $pass = $_POST['pass'];

    if(!$regno || !$fname || !$lname || !$dob || !$gender || !$fid || !$pass || !$sem){
        $error = "Fill all fields";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM student WHERE S_REGNO='$regno'");
        if(mysqli_num_rows($check) > 0){
            $error = "Register number exists";
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "INSERT INTO student
            (S_REGNO, FI_NAME, M_NAME, L_NAME, S_DOB, S_GENDER, F_ID, S_PASSWORD, SEM)
            VALUES ('$regno','$fname','$mname','$lname','$dob','$gender','$fid','$hashed_pass','$sem')";

            if(mysqli_query($conn, $sql)){
                $success = "Student added successfully!";
            } else {
                $error = mysqli_error($conn);
            }
        }
    }
}

$fac_res = mysqli_query($conn, "SELECT F_ID, F_NAME FROM faculty");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>

<body>

<div class="container">
<h2>Add Student</h2>

<?php if($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if($success) echo "<p style='color:green'>$success</p>"; ?>

<form method="POST">
    <input type="text" name="regno" placeholder="Register Number" required>
    <input type="text" name="fname" placeholder="First Name" required>
    <input type="text" name="mname" placeholder="Middle Name">
    <input type="text" name="lname" placeholder="Last Name" required>
    <input type="date" name="dob" required>
    <input type="text" name="gender" placeholder="Gender" required>

    <select name="fid" required>
        <option value="">Select Faculty</option>
        <?php while($fac = mysqli_fetch_assoc($fac_res)) { ?>
            <option value="<?php echo $fac['F_ID']; ?>">
                <?php echo $fac['F_NAME']; ?>
            </option>
        <?php } ?>
    </select>

    <input type="number" name="sem" placeholder="Semester" required>
    <input type="password" name="pass" placeholder="Password" required>

    <button name="add">Add Student</button>
</form>
</div>

</body>
</html>