<?php

include "../config/db.php";


$result=$conn->query("
SELECT * FROM attendance
ORDER BY marked_time DESC
");


?>


<html>

<body>

<h2>Live Attendance</h2>


<table border="1">

<tr>

<th>Student ID</th>
<th>Status</th>
<th>Time</th>

</tr>


<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td>
<?php echo $row['student_id']; ?>
</td>


<td>
<?php echo $row['attendance_status']; ?>
</td>


<td>
<?php echo $row['marked_time']; ?>
</td>


</tr>


<?php

}

?>


</table>


</body>

</html>