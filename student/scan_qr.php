<!DOCTYPE html>
<html>

<head>

<title>Scan QR Attendance</title>

<script src="https://unpkg.com/html5-qrcode"></script>

</head>


<body>

<h2>Scan Attendance QR</h2>


<div id="reader" style="width:300px"></div>


<script>

function onScanSuccess(decodedText, decodedResult){

    window.location.href =
    "mark_attendance.php?token=" + decodedText;

}


let scanner = new Html5QrcodeScanner(
    "reader",
    {
        fps:10,
        qrbox:250
    }
);


scanner.render(onScanSuccess);


</script>


</body>

</html>