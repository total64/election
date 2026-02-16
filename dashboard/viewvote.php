<?php
include('adminhome.php');
include('../backend/dbconfig.php');

$sql = "
SELECT 
    c.student_id,
    c.fname,
    c.lname,
    c.department,
    c.year,
    c.imagedata,
    COUNT(v.candidate_id) AS total_votes
FROM candidate c
LEFT JOIN votes v ON v.candidate_id = c.student_id
GROUP BY c.student_id
ORDER BY total_votes DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="contentpanel mt-4">
    <h2 class="text-uppercase mb-4">View Votes</h2>

    <div class="scrollable-table">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Image</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Department</th>
                    <th>Year</th>
                    <th>Total Votes</th>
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
                    <td>
                        <?php if(!empty($row['imagedata'])): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($row['imagedata']); ?>" 
                                 alt="<?= htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?>" width="80">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['fname']); ?></td>
                    <td><?= htmlspecialchars($row['lname']); ?></td>
                    <td><?= htmlspecialchars($row['department']); ?></td>
                    <td><?= htmlspecialchars($row['year']); ?></td>
                    <td><?= $row['total_votes']; ?></td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No candidates found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
