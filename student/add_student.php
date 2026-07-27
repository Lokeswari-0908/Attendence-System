<?php

include "../config/db.php";


if(isset($_POST['submit'])){


$roll_no = $_POST['roll_no'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$branch = $_POST['branch'];
$year = $_POST['year'];
$section = $_POST['section'];



$sql = "INSERT INTO students
(roll_no,name,email,password,branch,year,section)
VALUES
('$roll_no','$name','$email','$password','$branch','$year','$section')";



if($conn->query($sql)){

echo "<script>
alert('Student Added Successfully');
window.location='view_students.php';
</script>";

}

else{

echo "Error: ".$conn->error;

}


}

?>



<!DOCTYPE html>
<html>

<head>

<title>Add Student</title>

</head>


<body>


<h2>Add Student</h2>


<form method="POST">


Roll Number:
<br>
<input type="text" name="roll_no" required>
<br><br>


Name:
<br>
<input type="text" name="name" required>
<br><br>


Email:
<br>
<input type="email" name="email" required>
<br><br>


Password:
<br>
<input type="password" name="password" required>
<br><br>


Branch:
<br>
<input type="text" name="branch" required>
<br><br>


Year:
<br>
<input type="text" name="year" required>
<br><br>


Section:
<br>
<input type="text" name="section" required>
<br><br>


<input type="submit" name="submit" value="Add Student">


</form>


</body>

</html>