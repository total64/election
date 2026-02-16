<?php
include('adminhome.php');
include('../backend/dbconfig.php');

if(!isset($_SESSION['admin_id'])){
    header("Location: ../frontend/home.php");
    exit();
}

if(isset($_POST['start'])){
    mysqli_query($conn, "UPDATE election_status SET status='open' WHERE id=1");
    $_SESSION['msg'] = "Election started successfully!";
    $_SESSION['msg_type'] = "success";
}

if(isset($_POST['end'])){
    mysqli_query($conn, "UPDATE election_status SET status='closed' WHERE id=1");
    $_SESSION['msg'] = "Election ended successfully!";
    $_SESSION['msg_type'] = "success";
}

$result = mysqli_query($conn, "SELECT status FROM election_status WHERE id=1");
$row = mysqli_fetch_assoc($result);

$alert_msg = $_SESSION['msg'] ?? '';
$alert_type = $_SESSION['msg_type'] ?? '';
unset($_SESSION['msg'], $_SESSION['msg_type']);
?>

<div class="registrationform">
    <h2 class="text-upper">Election Control</h2>

    <?php if($alert_msg != ''): ?>
    <div id="alertMessage" style="margin:5px; padding:5px; 
        color: #005614ff ">
        <?= htmlspecialchars($alert_msg); ?>
    </div>

    <script>
        setTimeout(function () {
            var msg = document.getElementById('alertMessage');
            if(msg) msg.style.display = 'none';
        }, 5000);
    </script>
    <?php endif; ?>

    <p>Current Status: <strong><?= strtoupper($row['status']); ?></strong></p>

    <form method="POST">
        <?php if($row['status'] === 'closed'): ?>
            <button type="submit" name="start" class="btn btn-success">Start Election</button>
        <?php else: ?>
            <button type="submit" name="end" class="btn btn-danger">End Election</button>
        <?php endif; ?>
    </form>
</div>

<?php include('footer.php'); ?>
