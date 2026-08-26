<?php
session_start();
$election_active = include('../backend/check_election.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../frontend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimma University | Student Election System</title>
    <script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <link rel="stylesheet" href="../assets/css/student.css">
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
            <li><a href="studenthome.php" class="active">Home</a></li>
            <li><a href="about2.php">About</a></li>
            <li><a href="services2.php">Services</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="imagecont">
    <div class="overlay">
        <h1>
            Welcome, <?php echo htmlspecialchars($_SESSION['student_fname']); ?>
        </h1>
        <h2>JIT Student Election & Club Selection System</h2>
        <p>
            The Jimma Institute of Technology Student Election and Club Selection
            System is an online platform created to support student participation in university activities.
            Through this system, students can take part in student union elections and select clubs in a secure,
            transparent, and reliable manner. It promotes fairness, accountability, and active involvement in
            campus leadership and student life.
        </p>
    </div>
</section>



<section class="student">
    <div class="hello">
        <h2>JIT Student Election & Club Selection</h2>
    </div>

    <div class="box">
        <div class="image">
            <img src="../assets/image/vote.jpg" alt="vote">
        </div>
        <div class="titles">
            <h1>Vote your president</h1>
        </div>
        <div class="para">
            <p>
                This section allows students of Jimma Institute of Technology to vote for their student union
                president electronically. The system ensures that every eligible student can cast only one vote,
                protecting the integrity and confidentiality of the election process.
            </p>
        </div>
        <div class="start">
            <?php if($election_active): ?>
                <a href="candidate.php">start voting</a>
            <?php else: ?>
            <span style="color:red;font-weight:bold;">
                Voting is currently closed
            </span>
            <?php endif; ?>
    </div>

    </div>

    <div class="box">
        <div class="image">
            <img src="../assets/image/club.jpg" alt="club">
        </div>
        <div class="titles">
            <h1>Select clubs</h1>
        </div>
        <div class="para">
            <p>
                Through the club selection feature, students can explore and choose from various academic,
                cultural, social and recreational clubs offered by the university. This system helps students
                discover opportunities that match their interests and talents.
            </p>
        </div>
        <div class="start">
            <a href="club.php">select club</a>
        </div>
    </div>

    <div class="hello">
        <p>
            President elections and club selection are important aspects of student life in universities.
            Electing a president allows students to choose a leader who represents their voices and supports
            student interests. Club selection gives students the opportunity to engage in activities beyond
            the classroom and develop leadership and teamwork skills.
        </p>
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