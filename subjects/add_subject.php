<?php

include "../config/db.php";


if(isset($_POST['submit'])){


$subject_name = $_POST['subject_name'];
$subject_code = $_POST['subject_code'];
$teacher_id = $_POST['teacher_id'];
$semester = $_POST['semester'];


$sql = "INSERT INTO subjects
(subject_name, subject_code, teacher_id, semester)
VALUES
('$subject_name','$subject_code','$teacher_id','$semester')";


if($conn->query($sql)){


echo "<script>

alert('Subject Added Successfully');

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

<title>Add Subject</title>

</head>


<body>


<h2>Add Subject</h2>


<form method="POST">


Subject Name:
<br>
<input type="text" name="subject_name" required>

<br><br>


Subject Code:
<br>
<input type="text" name="subject_code" required>

<br><br>


Teacher ID:
<br>
<input type="number" name="teacher_id" required>

<br><br>


Semester:
<br>
<input type="text" name="semester" required>

<br><br>


<input type="submit" name="submit" value="Add Subject">


</form>


</body>

</html>