<?php

$conn = mysqli_connect("localhost","root","","attendance_system");

if(!$conn){
    die("DB Error");
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn,"
        UPDATE students
        SET enroll_request='1'
        WHERE id='$id'
    ");

    echo "Enrollment request sent";

}else{

    $check = mysqli_query($conn,"
        SELECT * FROM students
        WHERE enroll_request='1'
        LIMIT 1
    ");

    if(mysqli_num_rows($check) > 0){

        $row = mysqli_fetch_assoc($check);

        echo $row['fingerprint_id'];

    }else{

        echo "NO_ENROLL";
    }
}
?>