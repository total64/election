<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jimma University | Student Election System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons/css/all/all.min.css">
    <style>
        form p{
            text-align: center;
            color: red;
        }
    </style>
    <link rel="stylesheet" href="../assets/css/contactus.css">
</head>
<body>

<header class="menucont">
    <div class="logo-area">
        <a href="home.php" class="admin-menu">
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
            <li><a href="contactus.php" class="active">Contact Us</a></li>
            <li><a href="studentlogin.php">Login</a></li>
        </ul>
    </nav>
</header>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert <?= $_SESSION['msg_type']; ?>">
        <?= $_SESSION['msg']; ?>
    </div>
<?php 
    unset($_SESSION['msg'], $_SESSION['msg_type']);
endif; 
?>

<form action="../backend/processcontact.php" method="POST">
    <section class="form">
        <div class="us">
            <h1>Contact Us</h1>
        </div>

        <div class="inputs">
            <input type="text" name="name" id="name" placeholder="Your Name" onkeyup="nameValidation(this.id)" onmouseout="setIn(this.id)" onmouseover="setOut(this.id)" required>
            <p id="name_error"></p>
        </div>
        <div class="inputs">    
            <input type="email" name="email" id="email" placeholder="Email Address" onkeyup="emailValidation(this.id)" onmouseout="setIn(this.id)" onmouseover="setOut(this.id)" required>
            <p id="email_error"></p>
        </div>
        <div class="inputs">
            <input type="tel" name="phone" id="phone" placeholder="Phone Number" onkeyup="phoneValidation(this.id)" onmouseout="setIn(this.id)" onmouseover="setOut(this.id)" required>
            <p id="phone_error"></p>
        </div>
        <div class="inputs">
            <select name="subject" required>
                <option value="" disabled>Select Subject</option>
                <option value="Election">Election Issue</option>
                <option value="Club">Club Registration</option>
                <option value="Account">Account Problem</option>
                <option value="System">System Error</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="inputs">
            <textarea name="message" cols="30" rows="8" placeholder="Write Message Here..." required></textarea>
        </div>

        <div class="subclr">
            <input type="submit" name="submit" value="Submit">
            <input type="reset" value="Clear">
        </div>
    </section>
</form>

 <script src="../assets/js/javascript.js"></script> 
<footer class="footer">
    <div class="footer-container">
        <div class="follow">
            <h3>Follow Us</h3>
            <a href="#">GitHub</a>
            <a href="#">Instagram</a>
            <a href="#">Tiktok</a>
            <a href="#">Facebook</a>
        </div>

        <div class="follow">
            <h3>Quick Links</h3>
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="contactus.php">Contact</a>
        </div>

        <div class="follow">
            <h3>External Links</h3>
            <a href="https://www.website.com/">Create Website</a>
            <a href="https://ju.edu.et/">Jimma University</a>
            <a href="https://ju.edu.et/jit/">Jimma Institute Of Technology</a>
            <a href="https://en.wikipedia.org/wiki/Software_engineering">More About Software Engineering</a>
            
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