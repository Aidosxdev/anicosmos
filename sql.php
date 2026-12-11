<?php
mysqli_report(MYSQLI_REPORT_OFF);

$servername = "localhost";
$username = "anicosmo";        // Hostingdagi aniq DB user
$password = "arkenyo0982";    // Hostingdagi aniq DB parol
$dbname = "user8221_anicosmo";          // Hostingdagi aniq DB nomi (ko'pincha $username dan farq qiladi!)

$connect = mysqli_connect($servername, $username, $password, $dbname);
