<?php

include "../config/db.php";

// Latest Active Session

$sql = "SELECT * FROM attendance_sessions
        WHERE status='Active'
        ORDER BY session_id DESC
        LIMIT 1";

$result = $conn->query($sql);

if($result->num_rows == 0){

    die("<h2>No Active Attendance Session</h2>");

}

$session = $result->fetch_assoc();

$session_id = $session['session_id'];


// Fetch Present Students

$sql = "SELECT
        students.roll_no,
        students.name,
        attendance.marked_time

        FROM attendance

        JOIN students
        ON attendance.student_id = students.student_id

        WHERE attendance.session_id='$session_id'

        ORDER BY attendance.marked_time ASC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Live Attendance</title>

<meta http-equiv="refresh" content="5">

</head>

<body>

<h2>Live Attendance</h2>

<table border="1" cellpadding="10">

<tr>

<th>Roll No</th>
<th>Name</th>
<th>Marked Time</th>

</tr>

<?php

$count = 0;

while($row = $result->fetch_assoc()){

$count++;

?>

<tr>

<td><?php echo $row['roll_no']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['marked_time']; ?></td>

</tr>

<?php

}

?>

</table>

<br>

<h3>Total Present : <?php echo $count; ?></h3>

</body>

</html>