<?php
include('adminhome.php');
include('../backend/dbconfig.php');

$sql = "
SELECT 
    student.student_id,
    student.fname,
    student.lname,
    student.department,
    student.year,
    club.name AS club_name
FROM club_join
JOIN student ON club_join.student_id = student.student_id
JOIN club ON club_join.club_id = club.club_id
ORDER BY student.student_id ASC
";

$result = mysqli_query($conn, $sql);
?>

<div class="contentpanel mt-4">
    <h2 class="text-uppercase mb-4">Students Who Joined Clubs</h2>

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
                    <th>Club Name</th>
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
                    <td><?= htmlspecialchars($row['club_name']); ?></td>
                </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No students have joined any club yet</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
