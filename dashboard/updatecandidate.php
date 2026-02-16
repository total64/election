<?php
include('adminhome.php');
include('../backend/dbconfig.php');

$student_id = $_GET['student_id'];
$sql = "SELECT * FROM candidate WHERE student_id='$student_id'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>Candidate not found!</div>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<div class="updateform">
    <h2 class="text-upper">Update Candidate</h2>

    <form action="../backend/processupdatecandidate.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">

        <div class="update">
            <span class="input-group-text">First Name:</span>
            <input type="text" class="form-control" name="fname" value="<?php echo htmlspecialchars($row['fname']); ?>" required>
        </div>

        <div class="update">
            <span class="input-group-text">Last Name:</span>
            <input type="text" class="form-control" name="lname" value="<?php echo htmlspecialchars($row['lname']); ?>" required>
        </div>

        <div class="update">
            <span class="input-group-text">Department:</span>
            <select class="form-control" name="department" required>
                <option value="Software Engineering" <?php if($row['department']=='Software Engineering') echo 'selected'; ?>>Software Engineering</option>
                <option value="Computer Science" <?php if($row['department']=='Computer Science') echo 'selected'; ?>>Computer Science</option>
                <option value="Electrical Engineering" <?php if($row['department']=='Electrical Engineering') echo 'selected'; ?>>Electrical Engineering</option>
                <option value="Mechanical Engineering" <?php if($row['department']=='Mechanical Engineering') echo 'selected'; ?>>Mechanical Engineering</option>
            </select>
        </div>

        <div class="update">
            <span class="input-group-text">Year:</span>
            <input type="number" class="form-control" name="year" value="<?php echo htmlspecialchars($row['year']); ?>" required>
        </div>

        <div class="update">
            <span class="input-group-text" id="descr">Description:</span>
            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea>
        </div>

        <div class="update">
            <span class="input-group-text">Change Image:</span>
            <input class="form-control" type="file" name="imageField">
        </div>

        <div class="update">
            <input type="submit" class="btn btn-primary" name="submit" value="Update Candidate">
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
