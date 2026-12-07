<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "db_pwd_2611500013";

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = @mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
	die("Koneksi ke basis data gagal.");
}

mysqli_set_charset($koneksi, "utf8mb4");
if (!mysqli_query($koneksi, "SET SESSION sql_mode = IF(FIND_IN_SET('NO_AUTO_VALUE_ON_ZERO', @@SESSION.sql_mode), @@SESSION.sql_mode, CONCAT_WS(',', NULLIF(@@SESSION.sql_mode, ''), 'NO_AUTO_VALUE_ON_ZERO'))")) {
	die("Gagal mengaktifkan dukungan ID 0: " . mysqli_error($koneksi));
}
