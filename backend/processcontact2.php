<?php
session_start();
include('dbconfig.php');

if(isset($_POST['submit'])){

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if(empty($name) || empty($email) || empty($subject) || empty($message)){
        $_SESSION['msg'] = "All required fields must be filled.";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../frontend/contactus2.php");
        exit();
    }

    $sql = "INSERT INTO contact (name, email, phone, subject, message)
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if(mysqli_query($conn, $sql)){
        $_SESSION['msg'] = "Message sent successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error sending message.";
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: ../frontend/contactus2.php");
    exit();
}
?>
