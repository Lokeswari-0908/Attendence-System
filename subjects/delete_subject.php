<?php

include "../config/db.php";


$id = $_GET['id'];



$sql = "DELETE FROM subjects WHERE subject_id='$id'";



if($conn->query($sql)){


echo "<script>

alert('Subject Deleted Successfully');

window.location='view_subjects.php';

</script>";

}


else{


echo "Error: ".$conn->error;


}


?>