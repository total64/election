<?php
session_start();
include('dbconfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($password === $admin['password']) {

            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['fname'];

            if (!empty($admin['imagedata'])) {
                $_SESSION['admin_image'] = 'data:image/*;base64,' . base64_encode($admin['imagedata']);
            } else {
                $_SESSION['admin_image'] = '../assets/images/defaultadmin.jpg'; 
            }

            header("Location: ../dashboard/homepage.php");
            exit();

        } else {
            echo "<script>alert('Incorrect password'); window.location.href='../frontend/adminlogin.php';</script>";
            exit();
        }

    } else {
        echo "<script>alert('Admin not found'); window.location.href='../frontend/adminlogin.php';</script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
