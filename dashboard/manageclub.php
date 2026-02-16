<?php
include('adminhome.php');
include('../backend/dbconfig.php');
?>

<div class="container mt-4">
    <h2 class="text-uppercase mb-4">Manage Clubs</h2>

    <?php
    if(isset($_SESSION['msg'])){
        echo "<div class='alert alert-".$_SESSION['msg_type']."'>".$_SESSION['msg']."</div>";
        unset($_SESSION['msg']);
        unset($_SESSION['msg_type']);
    }
    ?>

    <div class="scrollable-table">
        <table class="table table-bordered table-hover bg-white mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Club ID</th>
                    <th>Club Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM club ORDER BY club_id DESC";
                $result = mysqli_query($conn, $sql);
                $no = 1;

                if($result && mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        $image = !empty($row['imagedata']) ? '<img src="data:image/*;base64,'.base64_encode($row['imagedata']).'" width="120">' : 'No Image';
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['club_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo $image; ?></td>
                    <td>
                        <a href="updateclub.php?name=<?php echo $row['name']; ?>" class="btn btn-warning btn-sm">Update</a>
                    </td>
                    <td>
                        <a href="deleteclub.php?name=<?php echo $row['name']; ?>" onclick="return confirm('Are you sure you want to delete this club?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No Clubs Found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include('footer.php');
?>
