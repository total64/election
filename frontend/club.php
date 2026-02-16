<?php
session_start();
include('../backend/dbconfig.php');
if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM club");

$club_msg = '';
$club_msg_type = '';
if(isset($_SESSION['club_msg'])) {
    $club_msg = $_SESSION['club_msg'];
    $club_msg_type = $_SESSION['club_msg_type'];
    unset($_SESSION['club_msg'], $_SESSION['club_msg_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimma University | Student Club Selection</title>
    <script>
        window.addEventListener("pageshow", function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <link rel="stylesheet" href="../assets/css/student.css">
</head>
<body>

<header class="menucont">
    <div class="logo-area">
        <a href="studenthome.php" class="admin-menu">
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
            <li><a href="services2.php">Services</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<?php if($club_msg != ''): ?>
    <div class="alert <?= $club_msg_type; ?>">
        <?= $club_msg; ?>
    </div>
<?php endif; ?>

<section class="club">
    <div class="club-header">
        <h1>Student Club Selection</h1>
        <p>
            Clubs provide students with opportunities to develop skills, explore interests and actively participate in campus life.
            Please select the club you would like to join.
        </p>
    </div>

    <div class="club-container">

        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <form method="POST" action="../backend/processclubjoin.php">
            <input type="hidden" name="club_id" value="<?= $row['club_id']; ?>">

            <div class="club-card">
                <img src="data:image/jpeg;base64,<?= base64_encode($row['imagedata']); ?>" alt="<?= $row['name']; ?>">
                <h3><?= htmlspecialchars($row['name']); ?></h3>
                <p class="club-desc"><?= htmlspecialchars($row['description']); ?></p>
                <button type="submit" class="join-btn">Join Club</button>
            </div>
        </form>
        <?php endwhile; ?>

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
