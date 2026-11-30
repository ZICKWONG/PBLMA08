<?php
// koneksi.php — koneksi ke database phpMyAdmin (MySQL)
// Sesuaikan $host, $user, $pass, $db dengan milikmu di phpMyAdmin.

$host = "localhost";
$user = "root";
$pass = "";
$db   = "agenda_kegiatan"; // Nama Database

// melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Gagal konek: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
