<?php
include('adminhome.php');
include('../backend/dbconfig.php');

if(!isset($_GET['name']) || empty($_GET['name'])){
    echo "<div class='alert alert-danger'>No club selected!</div>";
    exit();
}

$club_name = mysqli_real_escape_string($conn, $_GET['name']);
$sql = "SELECT * FROM club WHERE name='$club_name'";
$result = mysqli_query($conn, $sql);

if(!$result || mysqli_num_rows($result) == 0){
    echo "<div class='alert alert-danger'>Club not found!</div>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<div class="updateform">
    <h2 class="text-upper">Update Club</h2>

    <form action="../backend/processupdateclub.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
        <input type="hidden" name="original_club_id" value="<?php echo htmlspecialchars($row['club_id']); ?>">

        <div class="update">
            <span class="input-group-text">Club id</span>
            <input type="text" class="form-control" name="club_id"
                   value="<?php echo htmlspecialchars($row['club_id']); ?>" required>
        </div>

        <div class="update">
            <span class="input-group-text">Club Name</span>
            <input type="text" class="form-control" name="club_name"
                   value="<?php echo htmlspecialchars($row['name']); ?>" required>
        </div>

        <div class="update">
            <span class="input-group-text" id="descr">Description</span>
            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($row['description']); ?></textarea>
        </div>

        <div class="update" >
            <span class="input-group-text">Change Image</span>
            <input type="file" class="form-control" name="imageField">
            <?php
            if(!empty($row['imagename'])){
                echo '<img src="data:image/*;base64,'.base64_encode($row['imagedata']).'" width="120">';
            }
            ?>
        </div>

        <div class="update">
            <input type="submit" class="btn btn-primary" name="submit" value="Update Club">
        </div>

    </form>
</div>

<?php include('footer.php'); ?>
