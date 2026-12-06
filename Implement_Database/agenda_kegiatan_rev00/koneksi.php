<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "agenda_kegiatan"; //Nama Database

// supaya query yang gagal mengembalikan false (bukan error fatal) di PHP 8
mysqli_report(MYSQLI_REPORT_OFF);

// melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal konek: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>
