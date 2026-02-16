<?php
session_start();
include('dbconfig.php');

if (isset($_POST['submit'])) {

    $student_id  = mysqli_real_escape_string($conn, $_POST['student_id']);
    $fname       = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname       = mysqli_real_escape_string($conn, $_POST['lname']);
    $department  = mysqli_real_escape_string($conn, $_POST['department']);
    $year        = intval($_POST['year']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (empty($student_id) || empty($fname) || empty($lname) || empty($department) || empty($year) || empty($description)) {
        $_SESSION['msg'] = "All fields are required";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../dashboard/addcandidate.php");
        exit();
    }

    if (!isset($_FILES['imageField']) || $_FILES['imageField']['error'] != 0) {
        $_SESSION['msg'] = "Please upload candidate image";
        $_SESSION['msg_type'] = "warning";
        header("Location: ../dashboard/addcandidate.php");
        exit();
    }

    $imagename = $_FILES['imageField']['name'];
    $imagedata = addslashes(file_get_contents($_FILES['imageField']['tmp_name']));


    $check_student = "SELECT * FROM student WHERE student_id='$student_id'";
    $result_student = mysqli_query($conn, $check_student);

    if(mysqli_num_rows($result_student) == 0){
        $_SESSION['msg'] = "Student does not exist.";
        $_SESSION['msg_type'] = "warning";
        header("Location: ../dashboard/addcandidate.php");
        exit();
    }


    $check_candidate = "SELECT * FROM candidate WHERE student_id='$student_id'";
    $result_candidate = mysqli_query($conn, $check_candidate);

    if(mysqli_num_rows($result_candidate) > 0){
        $_SESSION['msg'] = "Candidate already exists";
        $_SESSION['msg_type'] = "warning";
        header("Location: ../dashboard/addcandidate.php");
        exit();
    }


    $sql = "INSERT INTO candidate (student_id, fname, lname, department, year, description, imagename, imagedata)
            VALUES ('$student_id', '$fname', '$lname', '$department', '$year', '$description', '$imagename', '$imagedata')";

    if(mysqli_query($conn, $sql)){
        $_SESSION['msg'] = "Candidate added successfully";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error adding candidate: ".mysqli_error($conn);
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: ../dashboard/addcandidate.php");
    exit();
}
?>
