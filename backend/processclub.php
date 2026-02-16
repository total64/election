<?php
session_start();
include('dbconfig.php');

if (isset($_POST['submit'])) {

    $club_name   = mysqli_real_escape_string($conn, $_POST['club_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (empty($club_name) || empty($description)) {
        $_SESSION['msg'] = "All fields are required";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../dashboard/addclub.php");
        exit();
    }

    $imagename = "default.jpg";
    $imagedata = null;

    if (isset($_FILES['imageField']) && $_FILES['imageField']['error'] == 0) {
        $imagename = $_FILES['imageField']['name'];
        $imagedata = addslashes(file_get_contents($_FILES['imageField']['tmp_name']));
    }

    $check = "SELECT * FROM club WHERE name='$club_name'";
    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['msg'] = "Club already exists";
        $_SESSION['msg_type'] = "warning";
        header("Location: ../dashboard/addclub.php");
        exit();
    }

    $result = mysqli_query($conn, "SELECT club_id FROM club ORDER BY club_id DESC LIMIT 1");
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $last_id = $row['club_id'];
        $num = (int) substr($last_id, 3) + 1;
        $club_id = 'CLB' . str_pad($num, 3, '0', STR_PAD_LEFT);
    } else {
        $club_id = 'CLB001';
    }

    $sql = "INSERT INTO club (club_id, name, description, imagename, imagedata)
            VALUES ('$club_id', '$club_name', '$description', '$imagename', ".($imagedata ? "'$imagedata'" : "NULL").")";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = "Club added successfully";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error adding club: " . mysqli_error($conn);
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: ../dashboard/addclub.php");
    exit();
}
?>
