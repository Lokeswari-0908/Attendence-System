<?php

session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

include "../config/db.php";

$student_id = $_SESSION['student_id'];

$sql = "SELECT
        subjects.subject_name,
        attendance_sessions.session_date,
        attendance.attendance_status,
        attendance.marked_time

        FROM attendance

        JOIN attendance_sessions
        ON attendance.session_id = attendance_sessions.session_id

        JOIN subjects
        ON attendance_sessions.subject_id = subjects.subject_id

        WHERE attendance.student_id='$student_id'

        ORDER BY attendance.marked_time DESC";

$result = $conn->query($sql);

// Statistics
$total_classes = $result->num_rows;

$present = 0;

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = $row;

    if($row['attendance_status']=="Present"){
        $present++;
    }

}

$percentage = 0;

if($total_classes > 0){
    $percentage = round(($present/$total_classes)*100,2);
}

?>

<!DOCTYPE html>
<html>

<head>

<title>My Attendance</title>

</head>

<body>

<h2>My Attendance</h2>

<table border="1" cellpadding="10">

<tr>

<th>Subject</th>
<th>Date</th>
<th>Status</th>
<th>Time</th>

</tr>

<?php

foreach($data as $row){

?>

<tr>

<td><?php echo $row['subject_name']; ?></td>

<td><?php echo $row['session_date']; ?></td>

<td><?php echo $row['attendance_status']; ?></td>

<td><?php echo $row['marked_time']; ?></td>

</tr>

<?php

}

?>

</table>

<br>

<h3>Total Classes : <?php echo $total_classes; ?></h3>

<h3>Present : <?php echo $present; ?></h3>

<h3>Attendance Percentage : <?php echo $percentage; ?>%</h3>

</body>

</html>