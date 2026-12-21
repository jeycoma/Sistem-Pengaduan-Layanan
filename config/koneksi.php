<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'pengaduan_layanan';

$mysqli = new mysqli($host, $user, $password, $database);
$mysqli->set_charset('utf8mb4');
