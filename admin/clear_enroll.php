<?php

$conn = mysqli_connect("localhost","root","","attendance_system");

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE students
SET enroll_request='0'
WHERE fingerprint_id='$id'
");

echo "CLEARED";

?>