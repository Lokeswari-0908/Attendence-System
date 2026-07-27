<?php

include "../config/db.php";

$subject_sql = "SELECT * FROM subjects";
$subject_result = $conn->query($subject_sql);

$subject_filter = "";
$date_filter = "";

if(isset($_GET['subject_id']) && $_GET['subject_id'] != ""){
    $subject_id = $_GET['subject_id'];
    $subject_filter = " attendance_sessions.subject_id='$subject_id' ";
}

if(isset($_GET['session_date']) && $_GET['session_date'] != ""){
    $session_date = $_GET['session_date'];
    $date_filter = " attendance_sessions.session_date='$session_date' ";
}

$where = "";

if($subject_filter != "" && $date_filter != ""){
    $where = "WHERE $subject_filter AND $date_filter";
}
elseif($subject_filter != ""){
    $where = "WHERE $subject_filter";
}
elseif($date_filter != ""){
    $where = "WHERE $date_filter";
}

$sql = "SELECT
        attendance.attendance_id,
        students.roll_no,
        students.name,
        attendance.attendance_status,
        attendance.marked_time,
        attendance_sessions.session_date,
        subjects.subject_name

        FROM attendance

        JOIN students
        ON attendance.student_id = students.student_id

        JOIN attendance_sessions
        ON attendance.session_id = attendance_sessions.session_id

        JOIN subjects
        ON attendance_sessions.subject_id = subjects.subject_id

        $where

        ORDER BY attendance.attendance_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Attendance Report</title>

</head>

<body>

<h2>Attendance Report</h2>

<form method="GET">

<label><b>Select Subject:</b></label>

<select name="subject_id">

<option value="">All Subjects</option>

<?php
while($subject = $subject_result->fetch_assoc()){
?>

<option value="<?php echo $subject['subject_id']; ?>">

<?php echo $subject['subject_name']; ?>

</option>

<?php
}
?>

</select>

<br><br>

<label><b>Select Date:</b></label>

<input type="date" name="session_date">

<br><br>

<input type="submit" value="Filter">

</form>

<br><br>

<table border="1" cellpadding="10">

<tr>

<th>Attendance ID</th>
<th>Subject</th>
<th>Roll No</th>
<th>Student Name</th>
<th>Status</th>
<th>Date</th>
<th>Time</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['attendance_id']; ?></td>

<td><?php echo $row['subject_name']; ?></td>

<td><?php echo $row['roll_no']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['attendance_status']; ?></td>

<td><?php echo $row['session_date']; ?></td>

<td><?php echo $row['marked_time']; ?></td>

</tr>

<?php

}

?>

</table>

</body>

</html>