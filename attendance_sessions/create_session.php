<?php

include "../config/db.php";

$subject_id = $_POST['subject_id'];

$date = date("Y-m-d");
$start_time = date("H:i:s");

// Attendance ends after 2 minutes
$end_time = date("H:i:s", strtotime("+2 minutes"));

$qr_token = uniqid();

$status = "Active";

$sql = "INSERT INTO attendance_sessions
(subject_id, session_date, start_time, end_time, qr_token, status)

VALUES

('$subject_id','$date','$start_time','$end_time','$qr_token','$status')";

if($conn->query($sql)){

    header("Location: live_qr.php?session_token=$qr_token");
    exit();

}
else{

    echo "Error: ".$conn->error;

}

?>