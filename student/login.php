<?php

session_start();

include "../config/db.php";


if(isset($_POST['login'])){


    $email = $_POST['email'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM students 
            WHERE email='$email' 
            AND password='$password'";


    $result = $conn->query($sql);


    if($result->num_rows > 0){


        $row = $result->fetch_assoc();


        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_name'] = $row['name'];


        header("Location: dashboard.php");
        exit();


    }
    else{

        echo "Invalid Email or Password";

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Student Login</title>

</head>


<body>


<h2>Student Login</h2>


<form method="POST">


Email:

<br>

<input type="email" name="email" required>


<br><br>


Password:

<br>

<input type="password" name="password" required>


<br><br>


<input type="submit" name="login" value="Login">


</form>


</body>

</html>