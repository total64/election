<?php
session_start();
include('dbconfig.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/home.php");
    exit();
}

if (isset($_POST['club_id'])) {

    $student_id = mysqli_real_escape_string($conn, $_SESSION['student_id']);
    $club_id    = mysqli_real_escape_string($conn, $_POST['club_id']);

    $check = mysqli_query(
        $conn,
        "SELECT id FROM club_join WHERE student_id='$student_id' AND club_id='$club_id'"
    );

    if (mysqli_num_rows($check) == 0) {
        mysqli_query(
            $conn,
            "INSERT INTO club_join (student_id, club_id, joined_at)
             VALUES ('$student_id', '$club_id', NOW())"
        );
        $_SESSION['club_msg'] = "You successfully joined the club!";
        $_SESSION['club_msg_type'] = "success";
    } else {
        $_SESSION['club_msg'] = "You already joined this club.";
        $_SESSION['club_msg_type'] = "warning";
    }

    header("Location: ../frontend/club.php");
    exit();
}
?>
