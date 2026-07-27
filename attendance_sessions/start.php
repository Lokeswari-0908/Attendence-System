<?php

include "../config/db.php";


$sql = "SELECT * FROM subjects";

$result = $conn->query($sql);

?>


<!DOCTYPE html>
<html>

<head>

<title>Start Attendance</title>

</head>


<body>


<h2>Start Attendance Session</h2>


<form method="POST" action="create_session.php">


Select Subject:

<br><br>


<select name="subject_id">


<?php

while($row = $result->fetch_assoc()){

?>

<option value="<?php echo $row['subject_id']; ?>">

<?php echo $row['subject_name']; ?>

</option>


<?php

}

?>


</select>


<br><br>


<input type="submit" value="Start Attendance">


</form>


</body>

</html>