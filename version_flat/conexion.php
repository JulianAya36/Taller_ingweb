<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conexion = mysqli_connect("mysql", "root", "1234", "web2"); // host = mysql
mysqli_set_charset($conexion, 'utf8mb4');
?>
