<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menambah data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
$kategori  = mysqli_real_escape_string($koneksi, $_POST['kategori']);
$tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$jam       = mysqli_real_escape_string($koneksi, $_POST['jam']);
$lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
$pic       = mysqli_real_escape_string($koneksi, $_POST['pic']);
$status    = mysqli_real_escape_string($koneksi, $_POST['status']);
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

$input = mysqli_query($koneksi, "INSERT INTO kegiatan (nama, kategori, tanggal, jam, lokasi, pic, status, deskripsi) VALUES('$nama', '$kategori', '$tanggal', '$jam', '$lokasi', '$pic', '$status', '$deskripsi')");

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href = 'form_kegiatan.php';
    </script>";
}
?>
