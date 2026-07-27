<?php

include "../config/db.php";


$id = $_GET['id'];



$sql = "DELETE FROM students WHERE student_id='$id'";



if($conn->query($sql)){


echo "<script>

alert('Student Deleted Successfully');

window.location='view_students.php';

</script>";


}

else{


echo "Error: ".$conn->error;


}


?>