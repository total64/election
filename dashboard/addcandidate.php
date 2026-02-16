<?php
include('adminhome.php');
?>

<div class="registrationform">
    <h2 class="text-upper">New Candidate</h2>

    <?php if (isset($_SESSION['msg'])): ?>
    <div id="alertMessage" style="margin:5px; padding:5px; 
        color: <?php
            if ($_SESSION['msg_type'] === 'success') echo '#005614ff';
            elseif ($_SESSION['msg_type'] === 'warning') echo '#9000acff';
            else echo '#100b0cff';
        ?>;">
        <?php echo $_SESSION['msg']; ?>
    </div>

    <script>
        setTimeout(function () {
            var msg = document.getElementById('alertMessage');
            if (msg) msg.style.display = 'none';
        }, 5000);
    </script>
    <?php
        unset($_SESSION['msg']);
        unset($_SESSION['msg_type']);
    endif;
    ?>

    <form action="../backend/processcandidate.php" method="POST" enctype="multipart/form-data">

        <div class="input-group">
            <span class="input-group-text">Student ID:</span>
            <input type="text" class="form-control" name="student_id" placeholder="Candidate ID" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">First Name:</span>
            <input type="text" class="form-control" name="fname" placeholder="First Name" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">Last Name:</span>
            <input type="text" class="form-control" name="lname" placeholder="Last Name" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">Department:</span>
            <select class="form-control" name="department" required>
                <option value="" disabled selected>Select Department</option>
                <option value="Software Engineering">Software Engineering</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Electrical Engineering">Electrical Engineering</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
            </select>
        </div>

        <div class="input-group">
            <span class="input-group-text">Year:</span>
            <input type="number" class="form-control" name="year" placeholder="Year" required>
        </div>

        <div class="input-group">
            <span class="input-group-text">Description:</span>
            <textarea class="form-control" name="description" placeholder="Description" rows="2" required></textarea>
        </div>

        <div class="input-group">
            <span class="input-group-text">Image:</span>
            <input type="file" class="form-control" name="imageField" accept="image/*" required>
        </div>
        
        <div class="input-group">
            <input type="submit" class="btn btn-primary" name="submit" value="Add New Candidate">
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
