<?php

include "../config/db.php";


$id = $_GET['id'];


// Fetch subject details

$sql = "SELECT * FROM subjects WHERE subject_id='$id'";

$result = $conn->query($sql);

$row = $result->fetch_assoc();



if(isset($_POST['update'])){


$subject_name = $_POST['subject_name'];
$subject_code = $_POST['subject_code'];
$teacher_id = $_POST['teacher_id'];
$semester = $_POST['semester'];



$sql = "UPDATE subjects SET

subject_name='$subject_name',
subject_code='$subject_code',
teacher_id='$teacher_id',
semester='$semester'

WHERE subject_id='$id'";



if($conn->query($sql)){


echo "<script>

alert('Subject Updated Successfully');

window.location='view_subjects.php';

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

<title>Edit Subject</title>

</head>


<body>


<h2>Edit Subject</h2>


<form method="POST">


Subject Name:

<br>

<input type="text" name="subject_name"
value="<?php echo $row['subject_name']; ?>">

<br><br>


Subject Code:

<br>

<input type="text" name="subject_code"
value="<?php echo $row['subject_code']; ?>">

<br><br>


Teacher ID:

<br>

<input type="number" name="teacher_id"
value="<?php echo $row['teacher_id']; ?>">

<br><br>


Semester:

<br>

<input type="text" name="semester"
value="<?php echo $row['semester']; ?>">

<br><br>



<input type="submit" name="update" value="Update Subject">


</form>


</body>

</html>