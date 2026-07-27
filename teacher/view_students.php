<?php

include "../config/db.php";

$result = $conn->query("SELECT * FROM students");

?>


<!DOCTYPE html>
<html>
<head>
<title>View Students</title>
</head>

<body>

<h2>Students List</h2>


<table border="1">

<tr>
<th>ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Email</th>
<th>Branch</th>
<th>Year</th>
<th>Section</th>
</tr>


<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td>
<?php echo $row['student_id']; ?>
</td>

<td>
<?php echo $row['roll_no']; ?>
</td>


<td>
<?php echo $row['name']; ?>
</td>


<td>
<?php echo $row['email']; ?>
</td>


<td>
<?php echo $row['branch']; ?>
</td>


<td>
<?php echo $row['year']; ?>
</td>


<td>
<?php echo $row['section']; ?>
</td>


</tr>


<?php } ?>


</table>


</body>
</html>