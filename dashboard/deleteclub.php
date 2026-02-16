<?php
session_start();
include('../backend/dbconfig.php');

if(!isset($_GET['name']) || empty($_GET['name'])){
    $_SESSION['msg'] = "No club selected!";
    $_SESSION['msg_type'] = "danger";
    header("Location: manageclub.php");
    exit();
}

$club_name = mysqli_real_escape_string($conn, $_GET['name']);

$sql = "DELETE FROM club WHERE name='$club_name'";

if(mysqli_query($conn, $sql)){
    $_SESSION['msg'] = "Club '$club_name' deleted successfully!";
    $_SESSION['msg_type'] = "success";
} else {
    $_SESSION['msg'] = "Error deleting club: " . mysqli_error($conn);
    $_SESSION['msg_type'] = "danger";
}

header("Location: manageclub.php");
exit();
?>
