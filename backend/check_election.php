<?php
include('dbconfig.php');

$q = mysqli_query($conn, "SELECT status FROM election_status WHERE id=1");
$row = mysqli_fetch_assoc($q);

if($row['status'] === 'open'){
    return true;
}
return false;
