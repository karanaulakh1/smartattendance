<?php
include("../database.php");

$id = $_GET['id'];
$fingerprint_id = $_GET['fingerprint_id'];

mysqli_query($conn,
"UPDATE students 
SET fingerprint_id='$fingerprint_id',
enroll_status='done'
WHERE id='$id'");

echo "Saved";
?>