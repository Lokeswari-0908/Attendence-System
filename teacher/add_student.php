<?php
include "../config/db.php";

if(isset($_POST['add'])){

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
    echo "Student Added Successfully";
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

Roll No:
<input type="text" name="roll_no"><br><br>


Name:
<input type="text" name="name"><br><br>


Email:
<input type="email" name="email"><br><br>


Password:
<input type="password" name="password"><br><br>


Branch:
<input type="text" name="branch"><br><br>


Year:
<input type="text" name="year"><br><br>


Section:
<input type="text" name="section"><br><br>


<button name="add">
Add Student
</button>


</form>


</body>
</html>