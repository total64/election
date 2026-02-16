<?php 
include('adminhome.php');
include('../backend/dbconfig.php');

$admin_id = $_SESSION['admin_id'] ?? null;

if (!$admin_id) {
    echo "<div class='alert alert-danger'>Please log in first!</div>";
    exit();
}

$sql = "SELECT * FROM admin WHERE admin_id='$admin_id'";
$result = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($result);
?>

<div class="container mt-4">
    <h2 class="text-uppercase mb-4">Admin Settings</h2>

    <?php if(isset($_SESSION['message'])): 
        $color = '#100b0cff';
        if($_SESSION['msg_type'] === 'success') $color = '#005614ff';
        elseif($_SESSION['msg_type'] === 'danger') $color = '#9000acff';
    ?>
        <div id="alertMessage" style="margin-bottom:10px; padding:5px; color:<?= $color ?>;">
            <?= $_SESSION['message']; ?>
        </div>

        <script>
            setTimeout(function () {
                var msg = document.getElementById('alertMessage');
                if (msg) msg.style.display = 'none';
            }, 5000);
        </script>

    <?php
        unset($_SESSION['message']);
        unset($_SESSION['msg_type']);
    endif;
    ?>

    <div class="settings-form">
        <form action="../backend/processsetting.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="admin_id" value="<?= htmlspecialchars($admin['admin_id']); ?>">

            <div class="update">
                <span class="input-group-text">First Name</span>
                <input type="text" class="form-control" name="fname" value="<?= htmlspecialchars($admin['fname']); ?>" required>
            </div>

            <div class="update">
                <span class="input-group-text">Last Name</span>
                <input type="text" class="form-control" name="lname" value="<?= htmlspecialchars($admin['lname']); ?>" required>
            </div>

            <div class="update">
                <span class="input-group-text">Email</span>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($admin['email']); ?>" required>
            </div>

            <div class="update">
                <span class="input-group-text">Username</span>
                <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($admin['username']); ?>" required>
            </div>

            <div class="update">
                <span class="input-group-text">Old Password</span>
                <input type="password" class="form-control" name="old_password" placeholder="Enter old password" required>
            </div>

            <div class="update">
                <span class="input-group-text">New Password</span>
                <input type="password" class="form-control" name="new_password" placeholder="Enter new password" required>
            </div>

            <div class="update">
                <span class="input-group-text">Profile Picture</span>
                <input type="file" class="form-control" name="profile_pic" accept="image/*">
                <?php
                if(!empty($admin['imagename'])){
                    echo '<img src="data:image/*;base64,'.base64_encode($admin['imagedata']).'" width="120">';
                }
                ?>
            </div>

            <div class="update">
                <input type="submit" class="btn btn-primary" name="submit" value="Update Settings">
            </div>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>
