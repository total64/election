<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="homecontainer">

    <div class="toppanel">
        <div class="container-fluid">
            <span class="admin">Admin Dashboard</span>
            <?php if(isset($_SESSION['admin_name'])): ?>
                <div class="d-flex align-items-center">
                    <span class="me-2">Welcome, <?= htmlspecialchars($_SESSION['admin_name']); ?></span>
                    <img src="<?= htmlspecialchars($_SESSION['admin_image']); ?>" class="admin-pro" alt="Admin Profile">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="leftpanel">
        <div class="container-fluid">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="homepage.php">
                        <i class="bi-house-fill me-2"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="addcandidate.php">
                        <i class="bi-compass-fill me-2"></i> Add Candidate
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="managecandidate.php">
                        <i class="bi-journal-check me-2"></i> Manage Candidate
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="electioncontrol.php">
                        <i class="bi-clock-fill me-2"></i> Election Conrol
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="addclub.php">
                        <i class="bi-gift-fill me-2"></i> Add Club
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="manageclub.php">
                        <i class="bi-tools me-2"></i> Manage Club
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="whovote.php">
                        <i class="bi-people-fill me-2"></i> Who Vote Candidate
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="whojoin.php">
                        <i class="bi-journal-text me-2"></i> Who Join Club
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="viewvote.php">
                        <i class="bi-bar-chart-fill me-2"></i> View Vote
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="setting.php">
                        <i class="bi-gear-fill me-2"></i> Settings
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="viewcontact.php">
                        <i class="bi-envelope-fill me-2"></i> Feedback
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="danger" href="../backend/logout.php">
                        <i class="bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="contentpanel bg-white">