<?php 
include('adminhome.php');
?>

<div class="registrationform">
    <h2 class="text-upper">Add New Club</h2>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert <?php echo $_SESSION['msg_type']; ?>" id="alert-message">
            <?php 
            echo $_SESSION['msg']; 
            unset($_SESSION['msg']); 
            unset($_SESSION['msg_type']);
            ?>
        </div>
        <script>
            setTimeout(function(){
                document.getElementById('alert-message').style.display = 'none';
            }, 5000);
        </script>
    <?php endif; ?>

    <form action="../backend/processclub.php" method="POST" enctype="multipart/form-data">
        <div class="input-group">
            <span class="input-group-text">Club ID</span>
            <input type="text" class="form-control" name="club_id" placeholder="Enter club id" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">Club Name</span>
            <input type="text" class="form-control" name="club_name" placeholder="Enter club name" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">Description</span>
            <textarea class="form-control" name="description" placeholder="Club description" rows="3" required></textarea>
        </div>

        <div class="input-group">
            <span class="input-group-text">Image</span>
            <input type="file" class="form-control" name="imageField" accept="image/*">
        </div>

        <div class="input-group">
            <input type="submit" class="btn btn-primary" name="submit" value="Add Club">
        </div>

    </form>
</div>

<?php
include('footer.php');
?>
