<?php
session_start();
include('dbconfig.php');

if (!isset($_SESSION['student_id'])) {
    echo "You must be logged in to join a club.";
    exit;
}


if (isset($_POST['club_id'], $_POST['student_id'])) {
    $club_id = intval($_POST['club_id']);
    $student_id = intval($_POST['student_id']);

  
    $checkQuery = "SELECT * FROM club_join WHERE student_id = $student_id";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (!$checkResult) {
        echo "Database error: " . mysqli_error($conn);
        exit;
    }

    if (mysqli_num_rows($checkResult) > 0) {
        echo "You have already joined a club!";
        exit;
    }

    $insertQuery = "INSERT INTO club_join (student_id, club_id) VALUES ($student_id, $club_id)";
    $insertResult = mysqli_query($conn, $insertQuery);

    if ($insertResult) {
        echo "Successfully joined the club!";
    } else {
        echo "Failed to join club. Please try again.";
    }
} else {
    echo "Invalid request.";
}
?>
