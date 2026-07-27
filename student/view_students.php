<?php

include "../config/db.php";

$sql = "SELECT * FROM students";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>View Students</title>

<style>

table{
    border-collapse: collapse;
    width:90%;
    margin:auto;
}

th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}

h2{
    text-align:center;
}

</style>

</head>


<body>

<h2>Student Details</h2>


<table>

<tr>

<th>Student ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Email</th>
<th>Password</th>
<th>Branch</th>
<th>Year</th>
<th>Section</th>
<th>Action</th>

</tr>


<?php

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['roll_no']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['password']; ?></td>

<td><?php echo $row['branch']; ?></td>

<td><?php echo $row['year']; ?></td>

<td><?php echo $row['section']; ?></td>
<td>

<a href="edit_student.php?id=<?php echo $row['student_id']; ?>">
Edit
</a>


&nbsp;


<a href="delete_student.php?id=<?php echo $row['student_id']; ?>"
onclick="return confirm('Are you sure you want to delete?');">
Delete
</a>

</td>

</tr>


<?php

}

?>


</table>


</body>

</html>