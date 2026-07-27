<?php
session_start();

include "../config/db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM teachers WHERE `E-mail`='$email' AND `Password`='$password'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $teacher = $result->fetch_assoc();

    $_SESSION['teacher_id'] = $teacher['Teacher_Id'];
    $_SESSION['teacher_name'] = $teacher['Name'];

    header("Location: dashboard.php");
    exit();

} else {

    echo "<script>
            alert('Invalid Email or Password');
            window.location='login.php';
          </script>";
}
?>