<?php

include "../config/db.php";


$id = $_GET['id'];


// Fetch student details

$sql = "SELECT * FROM students WHERE student_id='$id'";

$result = $conn->query($sql);

$row = $result->fetch_assoc();



if(isset($_POST['update'])){


$roll_no = $_POST['roll_no'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$branch = $_POST['branch'];
$year = $_POST['year'];
$section = $_POST['section'];



$sql = "UPDATE students SET

roll_no='$roll_no',
name='$name',
email='$email',
password='$password',
branch='$branch',
year='$year',
section='$section'

WHERE student_id='$id'";



if($conn->query($sql)){


echo "<script>

alert('Student Updated Successfully');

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

<title>Edit Student</title>

</head>


<body>


<h2>Edit Student Details</h2>


<form method="POST">


Roll Number:

<br>

<input type="text" name="roll_no" 
value="<?php echo $row['roll_no']; ?>">

<br><br>


Name:

<br>

<input type="text" name="name"
value="<?php echo $row['name']; ?>">

<br><br>


Email:

<br>

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<br><br>


Password:

<br>

<input type="password" name="password"
value="<?php echo $row['password']; ?>">

<br><br>


Branch:

<br>

<input type="text" name="branch"
value="<?php echo $row['branch']; ?>">

<br><br>


Year:

<br>

<input type="text" name="year"
value="<?php echo $row['year']; ?>">

<br><br>


Section:

<br>

<input type="text" name="section"
value="<?php echo $row['section']; ?>">

<br><br>



<input type="submit" name="update" value="Update Student">


</form>


</body>

</html>