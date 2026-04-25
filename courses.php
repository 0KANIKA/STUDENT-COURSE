<?php
session_start();
include("db.php");

// Get courses + enrolled count
$result = mysqli_query($conn, "
SELECT C.*, 
(SELECT COUNT(*) FROM enrollments E WHERE E.C_ID = C.C_ID) AS enrolled
FROM course C
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f3f6f9;
    margin: 0;
}

.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:black;
    padding:15px 40px;
    color:white;
}

.container {
    padding:40px;
    text-align:center;
}

.card-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.card {
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover {
    transform:translateY(-8px);
}

.btn {
    background:#10b981;
    color:white;
    padding:10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    width:100%;
}

.btn:disabled {
    background:gray;
    cursor:not-allowed;
}

select {
    width:100%;
    padding:8px;
    margin:10px 0;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Student Panel</h2>
</div>

<div class="container">
<h2>Available Courses</h2>

<div class="card-grid">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<?php
$max = $row['max_seats'];
$enrolled = $row['enrolled'];
$seats_left = $max - $enrolled;
?>

<div class="card">

    <h3><?php echo $row['C_NAME']; ?></h3>
    <p><b>Course ID:</b> <?php echo $row['C_ID']; ?></p>
    <p><b>Credits:</b> <?php echo $row['C_CREDITS']; ?></p>

    <p><b>Seats Left:</b> <?php echo $seats_left; ?> / <?php echo $max; ?></p>

<?php
$fac_res = mysqli_query($conn,"
SELECT F.F_ID, F.F_NAME 
FROM teaches T 
JOIN faculty F ON T.F_ID = F.F_ID
WHERE T.C_ID='{$row['C_ID']}'");
?>

<?php if(mysqli_num_rows($fac_res) > 0 && $seats_left > 0) { ?>

<form action="enroll.php" method="POST">
<input type="hidden" name="cid" value="<?php echo $row['C_ID']; ?>">

<select name="fid" required>
<?php while($fac=mysqli_fetch_assoc($fac_res)){ ?>
<option value="<?php echo $fac['F_ID']; ?>">
<?php echo $fac['F_NAME']; ?>
</option>
<?php } ?>
</select>

<button class="btn">Enroll</button>
</form>

<?php } else if($seats_left <= 0) { ?>

<p style="color:red;"><b>Course Full</b></p>

<?php } else { ?>

<p>No faculty assigned</p>

<?php } ?>

</div>

<?php } ?>

</div>
</div>

</body>
</html>