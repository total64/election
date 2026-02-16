<?php
include('adminhome.php');
include('../backend/dbconfig.php');
?>

<div class="container mt-4">
    <h2 class="title text-uppercase mb-4">Manage Candidates</h2>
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
                    <th>Student ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Department</th>
                    <th>Year</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT student_id, fname, lname, department, year, description, imagename, imagedata FROM candidate ORDER BY student_id DESC";
                $result = mysqli_query($conn, $sql);
                $no = 1;

                if($result && mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        $image = !empty($row['imagedata']) ? '<img src="data:image/*;base64,'.base64_encode($row['imagedata']).'" width="120">' : 'No Image';
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['student_id']); ?></td>
                    <td><?= htmlspecialchars($row['fname']); ?></td>
                    <td><?= htmlspecialchars($row['lname']); ?></td>
                    <td><?= htmlspecialchars($row['department']); ?></td>
                    <td><?= htmlspecialchars($row['year']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><?= $image; ?></td>
                    <td>
                        <a href="updatecandidate.php?student_id=<?= $row['student_id']; ?>" class="btn btn-warning btn-sm">Update</a>
                    </td>
                    <td>
                        <a href="deletecandidate.php?student_id=<?= $row['student_id']; ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this candidate?');">Delete</a>
                    </td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='10' class='text-center'>No Candidates Found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
