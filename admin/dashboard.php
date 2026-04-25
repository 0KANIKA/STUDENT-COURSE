<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        nav {
            background: #333;
            padding: 12px;
        }

        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 20px;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            font-size: 18px;
        }

        canvas {
            background: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_students.php">Students</a>
    <a href="manage_courses.php">Courses</a>
    <a href="../index.php">Logout</a>
</nav>

<div class="container">

    <h2> Admin Analytics Dashboard</h2>

    <!-- TOP STATS -->
    <div class="cards">
        <div class="card" id="topCourse">Loading...</div>
        <div class="card" id="topFaculty">Loading...</div>
    </div>

    <!-- CHARTS -->
    <canvas id="chart1"></canvas>
    <canvas id="chart2"></canvas>
    <canvas id="chart3"></canvas>

</div>

<script>

fetch("api_dashboard.php")
.then(res => res.json())
.then(data => {

    // 🔥 Top Course
    document.getElementById("topCourse").innerText =
        " Most Popular Course: " +
        data.top_course.C_NAME +
        " (" + data.top_course.total + " students)";

    // 👨‍🏫 Top Faculty
    document.getElementById("topFaculty").innerText =
        " Most Popular Faculty: " +
        data.top_faculty.F_NAME +
        " (" + data.top_faculty.total + " students)";


    // 📊 Chart 1: Students per course
    new Chart(document.getElementById("chart1"), {
        type: "bar",
        data: {
            labels: data.students_per_course.map(x => x.C_NAME),
            datasets: [{
                label: "Students",
                data: data.students_per_course.map(x => x.total_students)
            }]
        }
    });

    // 🥧 Chart 2: Popular courses
    new Chart(document.getElementById("chart2"), {
        type: "pie",
        data: {
            labels: data.popular_courses.map(x => x.C_NAME),
            datasets: [{
                label: "Enrollments",
                data: data.popular_courses.map(x => x.enrollments)
            }]
        }
    });

    // 📊 Chart 3: Faculty workload
    new Chart(document.getElementById("chart3"), {
        type: "bar",
        data: {
            labels: data.faculty_workload.map(x => x.F_NAME),
            datasets: [{
                label: "Courses Handled",
                data: data.faculty_workload.map(x => x.total_courses)
            }]
        }
    });

});

</script>

</body>
</html>