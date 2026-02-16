<?php
include('adminhome.php'); 
require_once('../backend/dbconfig.php');

$result_candidates = mysqli_query($conn, "SELECT COUNT(*) AS total FROM candidate");
$total_candidates = mysqli_fetch_assoc($result_candidates)['total'] ?? 0;

$result_clubs = mysqli_query($conn, "SELECT COUNT(*) AS total FROM club");
$total_clubs = mysqli_fetch_assoc($result_clubs)['total'] ?? 0;

$result_votes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM votes");
$total_votes = mysqli_fetch_assoc($result_votes)['total'] ?? 0;
?>

<div class="dashboard-home container mt-4">
    <h2>PRESIDENT ELECTION AND CLUB SELECTION</h2>

    <div class="dashboard-row">
        <div class="dashboard-card candidates">
            <i class="bi-people-fill dashboard-icon"></i>
            <div class="dashboard-info">
                <h5>Total Candidates</h5>
                <p><?= htmlspecialchars($total_candidates); ?></p>
            </div>
        </div>

        <div class="dashboard-card clubs">
            <i class="bi-gift-fill dashboard-icon"></i>
            <div class="dashboard-info">
                <h5>Total Clubs</h5>
                <p><?= htmlspecialchars($total_clubs); ?></p>
            </div>
        </div>

        <div class="dashboard-card votes">
            <i class="bi-bar-chart-fill dashboard-icon"></i>
            <div class="dashboard-info">
                <h5>Total Votes</h5>
                <p><?= htmlspecialchars($total_votes); ?></p>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
