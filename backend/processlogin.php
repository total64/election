<?php
session_start();
include('dbconfig.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // 1. Check the admin table first
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($password === $admin['password']) {
            $_SESSION['role']       = 'admin';
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['fname'];

            if (!empty($admin['imagedata'])) {
                $_SESSION['admin_image'] = 'data:image/*;base64,' . base64_encode($admin['imagedata']);
            } else {
                $_SESSION['admin_image'] = '../assets/images/defaultadmin.jpg';
            }

            $stmt->close();
            $conn->close();
            header("Location: ../dashboard/homepage.php");
            exit();
        } else {
            $stmt->close();
            $conn->close();
            echo "<script>alert('Incorrect password'); window.location.href='../frontend/login.php';</script>";
            exit();
        }
    }
    $stmt->close();

    // 2. Not found in admin table -> check the student table
    $stmt = $conn->prepare("SELECT * FROM student WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['role']          = 'student';
            $_SESSION['student_id']    = $user['student_id'];
            $_SESSION['student_fname'] = $user['fname'];
            $_SESSION['student_lname'] = $user['lname'];
            $_SESSION['student_name']  = $user['fname'] . " " . $user['lname'];

            $stmt->close();
            $conn->close();
            header("Location: ../frontend/studenthome.php");
            exit();
        } else {
            $stmt->close();
            $conn->close();
            echo "<script>alert('Incorrect password'); window.location.href='../frontend/login.php';</script>";
            exit();
        }
    }

    $stmt->close();
    $conn->close();

    // 3. Not found in either table
    echo "<script>alert('User not found'); window.location.href='../frontend/login.php';</script>";
    exit();
}

$conn->close();
?>