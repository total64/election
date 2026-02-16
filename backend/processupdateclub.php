<?php
session_start();
include('dbconfig.php');

if(isset($_POST['submit'])){

    $original_club_id = mysqli_real_escape_string($conn, $_POST['id']); 
    $club_id = mysqli_real_escape_string($conn, $_POST['club_id']);
    $club_name = mysqli_real_escape_string($conn, $_POST['club_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if(isset($_FILES['imageField']) && $_FILES['imageField']['error'] == 0){
        $imagename = mysqli_real_escape_string($conn, $_FILES['imageField']['name']);
        $imagedata = addslashes(file_get_contents($_FILES['imageField']['tmp_name']));

        $sql = "UPDATE club 
                SET club_id='$club_id',
                    name='$club_name',
                    description='$description',
                    imagename='$imagename',
                    imagedata='$imagedata'
                WHERE id='$original_club_id'";
    } else {
        $sql = "UPDATE club 
                SET club_id='$club_id',
                    name='$club_name',
                    description='$description'
                WHERE id='$original_club_id'";
    }

    if(mysqli_query($conn, $sql)){
        $_SESSION['msg'] = "Club updated successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error updating club: " . mysqli_error($conn);
        $_SESSION['msg_type'] = "danger";
    }


    header("Location: ../dashboard/manageclub.php");
    exit();
}
?>
