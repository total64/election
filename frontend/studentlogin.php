<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | Jimma University</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <header class="menucont">
        <div class="logo-area">
            <a href="adminlogin.php" class="admin-menu" title="Admin Login">
                <i class="fi fi-br-bars-sort"></i>
            </a>
            <div class="logo">
                <img src="../assets/image/logo.jpg" alt="Jimma University Logo">
                <span>Jimma University</span>
            </div>
        </div>
        <nav class="menubar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li><a href="studentlogin.php" class="active">Login</a></li>
            </ul>
        </nav>
    </header>
<section class="imagecont">
        <div class="login-container">
            <h2>Student Login</h2>
            <form action="../backend/processstudentlogin.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
</section>

    <footer class="footer">
        <div class="footer-container">
            <div class="follow">
                <h3>Follow Us</h3>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">GitHub</a>
                <a href="#">TikTok</a>
            </div>
            <div class="follow">
                <h3>Quick Links</h3>
                <a href="front.php">Home</a>
                <a href="election.php">Election</a>
                <a href="clubs.php">Clubs</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="follow">
                <h3>External Links</h3>
                <a href="#">Jimma University</a>
                <a href="#">Software Engineering</a>
                <a href="#">Web Development</a>
                <a href="#">Jimma Institute</a>
            </div>
            <div class="follow">
                <h3>Contact Us</h3>
                <p>+251-972-202-488</p>
                <p>totalnaaol@gmail.com</p>
                <p>Jimma, Oromia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Our Address: Vernero Building</p>
            <p>© 2025 3<sup>rd</sup> Year Students | All Rights Reserved</p>
        </div>
    </footer>
</body>
</html>
