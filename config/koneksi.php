<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_himti";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
mysqli_set_charset($koneksi, "utf8mb4");