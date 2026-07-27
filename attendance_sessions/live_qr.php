<?php

include "../config/db.php";
include "../phpqrcode/qrlib.php";

// Latest Active Session
$sql = "SELECT * FROM attendance_sessions
        WHERE status='Active'
        ORDER BY session_id DESC
        LIMIT 1";

$result = $conn->query($sql);

if($result->num_rows == 0){
    die("<h2>No Active Attendance Session</h2>");
}

$row = $result->fetch_assoc();

$session_id = $row['session_id'];
$end_time = $row['end_time'];

// Check if session time is over
$current_time = date("H:i:s");

if(strtotime($current_time) >= strtotime($end_time)){

    $conn->query("UPDATE attendance_sessions
                  SET status='Inactive'
                  WHERE session_id='$session_id'");

    die("<h2>Attendance Session Ended</h2>");
}

// Generate new token
$new_token = uniqid();

// Update token
$conn->query("UPDATE attendance_sessions
              SET qr_token='$new_token'
              WHERE session_id='$session_id'");

// QR folder
$qr_folder = "../qr/";

if(!file_exists($qr_folder)){
    mkdir($qr_folder,0777,true);
}

$file_name = $qr_folder.$new_token.".png";

// Generate QR
QRcode::png($new_token,$file_name,QR_ECLEVEL_L,10);

?>

<!DOCTYPE html>
<html>

<head>

<title>Live Attendance QR</title>

<script>

setTimeout(function(){

    location.reload();

},10000);

</script>

</head>

<body>

<h2>Live Attendance QR</h2>

<h3>QR changes every 10 seconds</h3>

<img src="<?php echo $file_name; ?>" width="250">

<p>
Token:
<?php echo $new_token; ?>
</p>

</body>

</html>