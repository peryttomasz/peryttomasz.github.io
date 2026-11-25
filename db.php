<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "mysql.cba.pl";
$user = "TWOJ_UZYTKOWNIK_BAZY";
$pass = "TWOJE_HASLO_BAZY";
$dbname = "TWOJA_NAZWA_BAZY";

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4");
?>
