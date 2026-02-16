<?php
session_start();
include('../backend/dbconfig.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: studentlogin.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM candidate");

$vote_msg = '';
$vote_msg_type = '';
if(isset($_SESSION['vote_msg'])) {
    $vote_msg = $_SESSION['vote_msg'];
    $vote_msg_type = $_SESSION['vote_msg_type'];
    unset($_SESSION['vote_msg'], $_SESSION['vote_msg_type']);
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
            <li><a href="studenthome.php">Home</a></li>
            <li><a href="about2.php">About</a></li>
            <li><a href="services2.php">Services</a></li>
            <li><a href="contactus2.php">Contact Us</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<?php if($vote_msg != ''): ?>
    <div class="alert <?= $vote_msg_type; ?>">
        <?= $vote_msg; ?>
    </div>
<?php endif; ?>

<section class="candidate">
    <div class="candidate-header">
        <h1>Student President Election</h1>
        <p>Please review the candidates carefully and select the one you believe can best represent students and lead the student union. Your vote is confidential and can be submitted only once.</p>
    </div>

    <div class="candidate-container">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <form action="../backend/voteprocess.php" method="POST">
            <input type="hidden" name="candidate_id" value="<?= $row['student_id']; ?>">
            <input type="hidden" name="student_id" value="<?= $_SESSION['student_id']; ?>">

            <div class="candidate-card">
                <img src="data:image/jpeg;base64,<?= base64_encode($row['imagedata']); ?>" alt="<?= $row['fname'] . ' ' . $row['lname']; ?>">
                <h3><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?></h3>
                <p class="department"><?= htmlspecialchars($row['department']); ?></p>
                <p class="manifesto"><?= htmlspecialchars($row['description']); ?></p>
                <button type="submit" class="vote-btn">Vote</button>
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
