<?php
session_start();
include('dbconfig.php');

if(isset($_POST['submit'])){

    $admin_id   = $_POST['admin_id'];
    $fname      = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname      = mysqli_real_escape_string($conn, $_POST['lname']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];

    $sql = "SELECT * FROM admin WHERE admin_id='$admin_id'";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) == 1){
        $admin = mysqli_fetch_assoc($result);

        if($old_password === $admin['password']){

            $update_fields = "
                fname='$fname',
                lname='$lname',
                username='$username',
                email='$email',
                password='$new_password'
            ";

            if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
                $imagename = $_FILES['profile_pic']['name'];
                $imagedata = addslashes(file_get_contents($_FILES['profile_pic']['tmp_name']));
                $update_fields .= ", imagename='$imagename', imagedata='$imagedata'";
            }

            $update_sql = "UPDATE admin SET $update_fields WHERE admin_id='$admin_id'";

            if(mysqli_query($conn, $update_sql)){
                $_SESSION['message'] = "Settings updated successfully!";
                $_SESSION['msg_type'] = "success";
            } else {
                $_SESSION['message'] = "Error updating settings: " . mysqli_error($conn);
                $_SESSION['msg_type'] = "danger";
            }

        } else {
            $_SESSION['message'] = "Old password is incorrect!";
            $_SESSION['msg_type'] = "danger";
        }

    } else {
        $_SESSION['message'] = "Admin not found!";
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: ../dashboard/setting.php");
    exit();
}
?>
