<?php
session_start();
include '../db.php';

if(!isset($_GET['id'])){
    die("Faculty ID missing");
}

$fac_id = $_GET['id'];

// 1️⃣ Get all courses this faculty is teaching
$courses_res = mysqli_query($conn, "SELECT C_ID FROM teaches WHERE F_ID='$fac_id'");
$courses = [];
while($row = mysqli_fetch_assoc($courses_res)){
    $courses[] = $row['C_ID'];
}

// 2️⃣ If faculty teaches no course, check if any student has this faculty
if(empty($courses)){
    $student_res = mysqli_query($conn, "SELECT S_REGNO FROM student WHERE F_ID='$fac_id'");
    if(mysqli_num_rows($student_res) > 0){
        echo "<script>
                alert('Cannot delete faculty: some students are assigned to this faculty.');
                window.location.href='manage_faculty.php';
              </script>";
        exit();
    }
    // Safe to delete
    mysqli_query($conn, "DELETE FROM faculty WHERE F_ID='$fac_id'");
    echo "<script>
            alert('Faculty removed successfully (not teaching any course).');
            window.location.href='manage_faculty.php';
          </script>";
    exit();
}

// 3️⃣ Check if all courses have at least one other faculty
foreach($courses as $course_id){
    $other_fac_res = mysqli_query($conn, "SELECT F_ID FROM teaches WHERE C_ID='$course_id' AND F_ID!='$fac_id'");
    if(mysqli_num_rows($other_fac_res) == 0){
        echo "<script>
                alert('Cannot delete faculty. Course $course_id has no other faculty assigned.');
                window.location.href='manage_faculty.php';
              </script>";
        exit();
    }
}

// 4️⃣ Reassign students in enrollments to another faculty
foreach($courses as $course_id){
    $other_fac = mysqli_fetch_assoc(mysqli_query($conn, "SELECT F_ID FROM teaches WHERE C_ID='$course_id' AND F_ID!='$fac_id'"));
    $new_fid = $other_fac['F_ID'];
    mysqli_query($conn, "UPDATE enrollments SET F_ID='$new_fid' WHERE C_ID='$course_id' AND F_ID='$fac_id'");
}

// 5️⃣ Reassign students table's F_ID
$student_res = mysqli_query($conn, "SELECT S_REGNO FROM student WHERE F_ID='$fac_id'");
while($student = mysqli_fetch_assoc($student_res)){
    $s_regno = $student['S_REGNO'];

    // Try to assign to any other faculty who teaches any of the same courses this student is enrolled in
    $enrolled_courses = mysqli_query($conn, "SELECT C_ID FROM enrollments WHERE S_REGNO='$s_regno'");
    $assigned = false;
    while($ec = mysqli_fetch_assoc($enrolled_courses)){
        $c_id = $ec['C_ID'];
        $other_fac_course = mysqli_query($conn, "SELECT F_ID FROM teaches WHERE C_ID='$c_id' AND F_ID!='$fac_id' LIMIT 1");
        if(mysqli_num_rows($other_fac_course) > 0){
            $new_fac = mysqli_fetch_assoc($other_fac_course);
            mysqli_query($conn, "UPDATE student SET F_ID='".$new_fac['F_ID']."' WHERE S_REGNO='$s_regno'");
            $assigned = true;
            break;
        }
    }
    // If no other faculty found, set NULL
    if(!$assigned){
        mysqli_query($conn, "UPDATE student SET F_ID=NULL WHERE S_REGNO='$s_regno'");
    }
}

// 6️⃣ Delete teaches entries and faculty
mysqli_query($conn, "DELETE FROM teaches WHERE F_ID='$fac_id'");
mysqli_query($conn, "DELETE FROM faculty WHERE F_ID='$fac_id'");

echo "<script>
        alert('Faculty removed successfully and students reassigned to existing faculties.');
        window.location.href='manage_faculty.php';
      </script>";
exit();
?>