<?php

session_start();

if(!isset($_SESSION['student_id'])){

    header("Location: login.php");
    exit();

}

include "../config/db.php";


$token = $_GET['token'];


$student_id = $_SESSION['student_id'];


// Check active session with QR token

$sql = "SELECT * FROM attendance_sessions
        WHERE qr_token='$token'
        AND status='Active'
        AND end_time >= CURTIME()";

$result = $conn->query($sql);


if($result->num_rows > 0){


    $session = $result->fetch_assoc();

    $session_id = $session['session_id'];


    // check already marked

    $check = "SELECT * FROM attendance 
              WHERE session_id='$session_id'
              AND student_id='$student_id'";


    $check_result = $conn->query($check);


    if($check_result->num_rows > 0){

        echo "Attendance Already Marked";

    }
    else{


        $insert = "INSERT INTO attendance
        (session_id, student_id, attendance_status, marked_by, reason, marked_time)

        VALUES

        ('$session_id',
        '$student_id',
        'Present',
        'Student',
        '',
        NOW())";


        if($conn->query($insert)){

            echo "Attendance Marked Successfully";

        }
        else{

            echo "Error: ".$conn->error;

        }


    }


}
else{

    echo "Attendance Session Closed or QR Expired";

}


?>