<?php

session_start();

if(!isset($_SESSION['student_id'])){

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Dashboard</title>

</head>

<body>

<h2>
Welcome, <?php echo $_SESSION['student_name']; ?>
</h2>

<h3>Student Dashboard</h3>

<br>

<a href="scan_qr.php">

<button>
Scan QR for Attendance
</button>

</a>

<br><br>

<a href="my_attendance.php">

<button>
My Attendance
</button>

</a>

<br><br>

<a href="logout.php">

<button>
Logout
</button>

</a>

</body>

</html>