<?php

include "../config/db.php";
include "../phpqrcode/qrlib.php";

$token = $_GET['token'];

$qr_folder = "../qr/";

if (!file_exists($qr_folder)) {
    mkdir($qr_folder, 0777, true);
}

$file_name = $qr_folder . $token . ".png";

QRcode::png($token, $file_name, QR_ECLEVEL_L, 10);

?>

<!DOCTYPE html>
<html>

<head>
<title>QR Code</title>
</head>

<body>

<h2>Attendance QR Code</h2>

<img src="<?php echo $file_name; ?>">

<br><br>

<p>Token: <?php echo $token; ?></p>

</body>

</html>