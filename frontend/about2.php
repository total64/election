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
    <title>Jimma University | Student Election & Club System</title>
    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <link rel="stylesheet" href="../assets/css/about.css">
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
            <li><a href="about2.php" class="active">About</a></li>
            <li><a href="services2.php">Services</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="about">
    <div class="about-container">
        <h1>About the Student Election & Club Selection System</h1>

        <p class="intro">
            The Jimma University Student Election and Club Selection System is a web-based platform
            designed to digitize both student leadership elections and club membership selection.
            It ensures transparency, efficiency, and equal participation for all students.
        </p>

        <div class="about-content">
            <div class="about-box">
                <i class="fi fi-rr-bullseye"></i>
                <h3>Our Mission</h3>
                <p>
                    To provide a reliable and user-friendly digital election system that
                    promotes fairness, transparency, and active student participation
                    in leadership selection and club membership.
                </p>
            </div>

            <div class="about-box">
                <i class="fi fi-rr-eye"></i>
                <h3>Our Vision</h3>
                <p>
                    To become a trusted digital voting and club selection solution within
                    Jimma University that supports democratic values and strengthens student governance.
                </p>
            </div>

            <div class="about-box">
                <i class="fi fi-rr-shield-check"></i>
                <h3>System Values</h3>
                <p>
                    Security, accuracy, transparency, and accessibility are the core values
                    that guide the development of this election and club selection system.
                </p>
            </div>
        </div>

        <div class="about-content">
            <div class="about-box">
                <i class="fi fi-rr-vote-yea"></i>
                <h3>Student Elections</h3>
                <p>
                    Enables students to vote securely for their representatives and leaders.
                    The system provides real-time vote counting, fair processes, and transparent
                    election results.
                </p>
            </div>

            <div class="about-box">
                <i class="fi fi-rr-users"></i>
                <h3>Club Selection</h3>
                <p>
                    Allows students to browse available clubs, apply for membership, and join
                    student organizations easily without paperwork or long manual processes.
                </p>
            </div>

            <div class="about-box">
                <i class="fi fi-rr-lock"></i>
                <h3>Security & Transparency</h3>
                <p>
                    Secure authentication ensures that only eligible students participate in
                    elections and club selection, maintaining fairness and data integrity.
                </p>
            </div>
        </div>

        <div class="about-details">
            <h2>Why This System?</h2>
            <ul>
                <li>✔ Secure online voting system</li>
                <li>✔ Easy club registration and selection</li>
                <li>✔ Transparent election results</li>
                <li>✔ Reduced manual paperwork</li>
                <li>✔ Accessible anytime, anywhere</li>
            </ul>
        </div>

        <div class="about-footer">
            <p>
                This system is developed by 3<sup>rd</sup> Year Software Engineering students of
                Jimma University to enhance digital student services, leadership selection,
                and club participation.
            </p>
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
            <a href="services2.php">Service</a>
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
