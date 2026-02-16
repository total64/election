<?php
session_start();
include('dbconfig.php');

if(isset($_POST['submit'])) {

    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $fname      = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname      = mysqli_real_escape_string($conn, $_POST['lname']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $year       = intval($_POST['year']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (empty($student_id) || empty($fname) || empty($lname) || empty($department) || empty($year) || empty($description)) {
        $_SESSION['msg'] = "All fields are required";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../dashboard/managecandidate.php");
        exit();
    }

    $check_student = "SELECT * FROM student WHERE student_id='$student_id'";
    $result_student = mysqli_query($conn, $check_student);

    if(mysqli_num_rows($result_student) == 0){
        $_SESSION['msg'] = "Student does not exist. Cannot update candidate.";
        $_SESSION['msg_type'] = "warning";
        header("Location: ../dashboard/managecandidate.php");
        exit();
    }


    if(isset($_FILES['imageField']) && $_FILES['imageField']['error'] == 0) {
        $imagename = $_FILES['imageField']['name'];
        $imagedata = addslashes(file_get_contents($_FILES['imageField']['tmp_name']));

        $sql_update = "UPDATE candidate
                       SET fname='$fname', lname='$lname', department='$department', year='$year',
                           description='$description', imagename='$imagename', imagedata='$imagedata'
                       WHERE student_id='$student_id'";
    } else {
        $sql_update = "UPDATE candidate
                       SET fname='$fname', lname='$lname', department='$department', year='$year',
                           description='$description'
                       WHERE student_id='$student_id'";
    }

    if(mysqli_query($conn, $sql_update)){
        $_SESSION['msg'] = "Candidate updated successfully";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error updating candidate: ".mysqli_error($conn);
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: ../dashboard/managecandidate.php");
    exit();
}
?>
