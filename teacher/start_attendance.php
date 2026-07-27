<?php

include "../config/db.php";


if(isset($_POST['start'])){


$subject_id=$_POST['subject_id'];

$token = rand(100000,999999);


$sql="INSERT INTO attendance_sessions
(subject_id,session_date,start_time,qr_token,status)
VALUES
('$subject_id',CURDATE(),NOW(),'$token','active')";


if($conn->query($sql)){

echo "Attendance Started <br>";
echo "QR Token : ".$token;

}

else{

echo $conn->error;

}


}

?>


<html>

<body>


<h2>Start Attendance</h2>


<form method="POST">


Subject ID:

<input type="number" name="subject_id">


<br><br>


<button name="start">
Start Attendance
</button>


</form>


</body>

</html>