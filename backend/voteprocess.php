<?php
session_start();
include('dbconfig.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/home.php");
    exit();
}

if (isset($_POST['candidate_id'])) {

    $voter_id = mysqli_real_escape_string($conn, $_SESSION['student_id']);
    $candidate_id = mysqli_real_escape_string($conn, $_POST['candidate_id']);

    $check = mysqli_query($conn, "SELECT id FROM votes WHERE student_id='$voter_id'");

    if (mysqli_num_rows($check) == 0) {
        $query = "INSERT INTO votes (student_id, candidate_id, vote_time) VALUES ('$voter_id', '$candidate_id', NOW())";
        if(mysqli_query($conn, $query)) {
            $_SESSION['vote_msg'] = "You successfully voted!";
            $_SESSION['vote_msg_type'] = "success";
        } else {
            $_SESSION['vote_msg'] = "Error voting: " . mysqli_error($conn);
            $_SESSION['vote_msg_type'] = "warning";
        }
    } else {
        $_SESSION['vote_msg'] = "You have already voted once.";
        $_SESSION['vote_msg_type'] = "warning";
    }

    header("Location: ../frontend/candidate.php");
    exit();
}
?>
