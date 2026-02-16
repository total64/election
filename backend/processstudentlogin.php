<?php
session_start();
include('dbconfig.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM student WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) { 
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['student_fname'] = $user['fname']; 
            $_SESSION['student_lname'] = $user['lname']; 
            $_SESSION['student_name'] = $user['fname'] . " " . $user['lname']; 

            header("Location: ../frontend/studenthome.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password'); window.location.href='../frontend/studentlogin.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='../frontend/studentlogin.php';</script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
