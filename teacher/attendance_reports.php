<?php

include "../config/db.php";


$result=$conn->query("
SELECT 
students.name,
attendance.attendance_status,
attendance.marked_time

FROM attendance

JOIN students

ON attendance.student_id = students.student_id

");


?>


<html>

<body>


<h2>Attendance Reports</h2>


<table border="1">

<tr>

<th>Name</th>
<th>Status</th>
<th>Date</th>

</tr>


<?php

while($row=$result->fetch_assoc()){

?>


<tr>

<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['attendance_status']; ?>
</td>


<td>
<?php echo $row['marked_time']; ?>
</td>


</tr>


<?php } ?>


</table>


</body>

</html>