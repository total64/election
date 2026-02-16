<?php
session_start();
include('../backend/dbconfig.php');

if(!isset($_GET['student_id']) || empty($_GET['student_id'])){
    $_SESSION['message'] = 'No candidate ID provided!';
    $_SESSION['msg_type'] = 'danger';
    header('Location: managecandidate.php');
    exit();
}

$student_id = mysqli_real_escape_string($conn, $_GET['student_id']);

$sql_delete = "DELETE FROM candidate WHERE student_id='$student_id'";

if(mysqli_query($conn, $sql_delete)){
    $_SESSION['message'] = 'Candidate deleted successfully!';
    $_SESSION['msg_type'] = 'success';
} else {
    $_SESSION['message'] = 'Error deleting candidate: ' . mysqli_error($conn);
    $_SESSION['msg_type'] = 'danger';
}

header('Location: managecandidate.php');
exit();
?>
