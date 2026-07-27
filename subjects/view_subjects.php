<?php

include "../config/db.php";


$sql = "SELECT * FROM subjects";

$result = $conn->query($sql);

?>


<!DOCTYPE html>
<html>

<head>

<title>View Subjects</title>

<style>

table{
    border-collapse:collapse;
    width:80%;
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


<h2>Subject Details</h2>


<table>


<tr>

<th>Subject ID</th>
<th>Subject Name</th>
<th>Subject Code</th>
<th>Teacher ID</th>
<th>Semester</th>
<th>Action</th>

</tr>



<?php

while($row = $result->fetch_assoc()){

?>


<tr>

<td><?php echo $row['subject_id']; ?></td>

<td><?php echo $row['subject_name']; ?></td>

<td><?php echo $row['subject_code']; ?></td>

<td><?php echo $row['teacher_id']; ?></td>

<td><?php echo $row['semester']; ?></td>
<td>

<a href="edit_subject.php?id=<?php echo $row['subject_id']; ?>">
Edit
</a>

&nbsp;

<a href="delete_subject.php?id=<?php echo $row['subject_id']; ?>"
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