<?php
session_start();
include('dbconfig.php');

$student_id = $_POST['student_id'];
$club_id    = $_POST['club_id'];

$check = "SELECT * FROM club_join 
          WHERE student_id='$student_id' AND club_id='$club_id'";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){
    $_SESSION['msg'] = "You already joined this club!";
    header("Location: clubs.php");
    exit();
}

$sql = "INSERT INTO club_join (student_id, club_id)
        VALUES ('$student_id', '$club_id')";

if(mysqli_query($conn, $sql)){
    $_SESSION['msg'] = "You joined the club successfully!";
}

header("Location: clubs.php");
exit();
?>
