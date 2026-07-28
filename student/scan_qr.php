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

function onScanSuccess(decodedText, decodedResult) {

    window.location.href = "mark_attendance.php?token=" + decodedText;

}

let html5QrCode = new Html5Qrcode("reader");

html5QrCode.start(
    {
        facingMode: "environment"   // Back Camera
    },
    {
        fps: 10,
        qrbox: 250
    },
    onScanSuccess
);

</script>

</body>
</html>