<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['teacher_name'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Teacher Dashboard</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f2f2f2;
}

.header{
    background:#2c3e50;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:80%;
    margin:30px auto;
}

.card{
    background:white;
    width:220px;
    height:120px;
    display:inline-block;
    margin:15px;
    text-align:center;
    padding-top:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

.card a{
    text-decoration:none;
    color:#2c3e50;
    font-size:18px;
    font-weight:bold;
}

.logout{
    text-align:center;
    margin-top:30px;
}

.logout a{
    background:red;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>


<body>


<div class="header">

<h1>QR Attendance System</h1>

<h3>
Welcome, <?php echo $name; ?>
</h3>

</div>


<div class="container">


<div class="card">
<a href="../students/add_student.php">
Add Student
</a>
</div>


<div class="card">
<a href="../students/view_students.php">
View Students
</a>
</div>

<div class="card">
<a href="../attendance_sessions/start.php">
Start Attendance
</a>
</div>

<div class="card">
<a href="../reports/live_attendance.php">
Live Attendance
</a>
</div>

<div class="card">
<a href="../reports/attendance_report.php">
Attendance Reports
</a>
</div>

</div>



<div class="logout">

<a href="logout.php">
Logout
</a>

</div>


</body>
</html>