<?php
$DB_HOST = $_ENV['DB_HOST'] ?? 'localhost';
$DB_USER = $_ENV['DB_USER'] ?? 'root';
$DB_PASS = $_ENV['DB_PASS'] ?? '';
$DB_NAME = $_ENV['DB_NAME'] ?? 'web2';
$conexion = mysqli_init();
mysqli_options($conexion, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
if (!mysqli_real_connect($conexion, $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME)) {
  http_response_code(500); echo 'Error DB: '.htmlspecialchars(mysqli_connect_error()); exit;
}
mysqli_set_charset($conexion, 'utf8mb4');