<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimma University | Services</title>
    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <link rel="stylesheet" href="../assets/css/services.css">
</head>
<body>

<header class="menucont">
    <div class="logo-area">
        <a href="studenthome.php" class="admin-menu" title="Home">
            <i class="fi fi-rr-home"></i>
        </a>

        <div class="logo">
            <img src="../assets/image/logo.jpg" alt="Jimma University Logo">
            <span>Jimma University</span>
        </div>
    </div>

    <nav class="menubar">
        <ul>
            <li><a href="studenthome.php">Home</a></li>
            <li><a href="about2.php">About</a></li>
            <li><a href="services2.php" class="active">Services</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
            <li><a href="../backend/logout.php.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="services">
    <div class="services-container">
        <h1>Our Services</h1>
        <p class="intro">
            The Jimma University Student Election and Club Selection System provides modern digital solutions 
            to make student participation easier, faster, and transparent.
        </p>

        <div class="services-content">
            <div class="service-box">
                <i class="fi fi-rr-vote-yea"></i>
                <h3>Secure Elections</h3>
                <p>
                    Cast your vote securely for student representatives with real-time result tracking.
                </p>
            </div>

            <div class="service-box">
                <i class="fi fi-rr-users"></i>
                <h3>Club Selection</h3>
                <p>
                    Browse, apply, and join student clubs easily without paperwork or delays.
                </p>
            </div>

            <div class="service-box">
                <i class="fi fi-rr-lock"></i>
                <h3>Data Security</h3>
                <p>
                    Protects student information and ensures election and club data integrity.
                </p>
            </div>

            <div class="service-box">
                <i class="fi fi-rr-clock"></i>
                <h3>Real-time Updates</h3>
                <p>
                    Get instant notifications and updates about elections and club activities.
                </p>
            </div>

            <div class="service-box">
                <i class="fi fi-rr-bullseye"></i>
                <h3>User-friendly Interface</h3>
                <p>
                    Easy to navigate system that allows all students to participate effortlessly.
                </p>
            </div>
        </div>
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
            <a href="studenthome.php">Home</a>
            <a href="candidate.php">Election</a>
            <a href="club.php">Clubs</a>
            <a href="contactus2.php">Contact</a>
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
        <p>© 2025 3<sup>rd</sup> Year Students || All Rights Reserved</p>
    </div>
</footer>

</body>
</html>
