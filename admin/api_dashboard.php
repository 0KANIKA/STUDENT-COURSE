<?php
include '../db.php';

/* 1. Students per course */
$sql1 = "
SELECT C.C_NAME, COUNT(E.S_REGNO) AS total_students
FROM enrollments E
JOIN course C ON E.C_ID = C.C_ID
GROUP BY C.C_ID, C.C_NAME
";
$result1 = mysqli_query($conn, $sql1);
$data1 = [];
while($row = mysqli_fetch_assoc($result1)) {
    $data1[] = $row;
}


/* 2. Popular courses */
$sql2 = "
SELECT C.C_NAME, COUNT(E.S_REGNO) AS enrollments
FROM enrollments E
JOIN course C ON E.C_ID = C.C_ID
GROUP BY C.C_ID, C.C_NAME
ORDER BY enrollments DESC
";
$result2 = mysqli_query($conn, $sql2);
$data2 = [];
while($row = mysqli_fetch_assoc($result2)) {
    $data2[] = $row;
}


/* 3. Faculty workload */
$sql3 = "
SELECT F.F_NAME, COUNT(C.C_ID) AS total_courses
FROM faculty F
JOIN teaches T ON F.F_ID = T.F_ID
JOIN course C ON T.C_ID = C.C_ID
GROUP BY F.F_ID, F.F_NAME
";
$result3 = mysqli_query($conn, $sql3);
$data3 = [];
while($row = mysqli_fetch_assoc($result3)) {
    $data3[] = $row;
}


/* 4. Most Popular Course */
$sql4 = "
SELECT C.C_NAME, COUNT(E.S_REGNO) AS total
FROM enrollments E
JOIN course C ON E.C_ID = C.C_ID
GROUP BY C.C_ID
ORDER BY total DESC
LIMIT 1
";
$res4 = mysqli_query($conn, $sql4);
$top_course = mysqli_fetch_assoc($res4);


/* 5. Most Popular Faculty */
$sql5 = "
SELECT F.F_NAME, COUNT(E.S_REGNO) AS total
FROM enrollments E
JOIN faculty F ON E.F_ID = F.F_ID
GROUP BY F.F_ID
ORDER BY total DESC
LIMIT 1
";
$res5 = mysqli_query($conn, $sql5);
$top_faculty = mysqli_fetch_assoc($res5);


/* Output JSON */
header('Content-Type: application/json');

echo json_encode([
    "students_per_course" => $data1,
    "popular_courses" => $data2,
    "faculty_workload" => $data3,
    "top_course" => $top_course,
    "top_faculty" => $top_faculty
]);
?>