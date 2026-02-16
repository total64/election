<?php
include('adminhome.php');
include('../backend/dbconfig.php');

$sql = "
SELECT s.student_id, s.fname, s.lname, s.department, s.year
FROM votes
JOIN student s ON votes.student_id = s.student_id
ORDER BY s.student_id ASC
";

$result = mysqli_query($conn, $sql);
?>

<div class="contentpanel mt-4">
    <h2 class="text-uppercase mb-4">Students Who Voted</h2>

    <div class="scrollable-table">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Student ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Department</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['student_id']); ?></td>
                    <td><?= htmlspecialchars($row['fname']); ?></td>
                    <td><?= htmlspecialchars($row['lname']); ?></td>
                    <td><?= htmlspecialchars($row['department']); ?></td>
                    <td><?= htmlspecialchars($row['year']); ?></td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No votes yet</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
