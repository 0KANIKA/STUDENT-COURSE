<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: #f4f6f9;
}

/* Navbar */
.navbar {
    background: #333;
    padding: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: white;
    font-size: 20px;
    font-weight: bold;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

.nav-links li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

/* Container */
.container {
    padding: 20px;
}

/* Cards */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card h3 {
    margin-bottom: 15px;
}

/* Button */
.btn {
    display: inline-block;
    padding: 8px 15px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.btn:hover {
    background: #0056b3;
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">Admin Panel</div>
    <ul class="nav-links">
        <li><a href="admin_dashboard.php">Home</a></li>
        <li><a href="manage_faculty.php">Faculty</a></li>
        <li><a href="manage_courses.php">Courses</a></li>
        <li><a href="../index.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Welcome Admin </h2>

    <div class="card-grid">

        <div class="card">
            <h3>Manage Faculty</h3>
            <a href="manage_faculty.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>Manage Students</h3>
            <a href="manage_students.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3>Manage Courses</h3>
            <a href="manage_courses.php" class="btn">Go</a>
        </div>

        <div class="card">
            <h3> Analytics Dashboard</h3>
            <a href="dashboard.php" class="btn">Open</a>
        </div>

    </div>
</div>

</body>
</html>