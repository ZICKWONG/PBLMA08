<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh mengubah data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id        = (int)$_POST['id'];
$nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
$kategori  = mysqli_real_escape_string($koneksi, $_POST['kategori']);
$tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$jam       = mysqli_real_escape_string($koneksi, $_POST['jam']);
$lokasi    = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
$pic       = mysqli_real_escape_string($koneksi, $_POST['pic']);
$status    = mysqli_real_escape_string($koneksi, $_POST['status']);
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

$result = mysqli_query($koneksi, "UPDATE kegiatan SET nama='$nama', kategori='$kategori', tanggal='$tanggal', jam='$jam', lokasi='$lokasi', pic='$pic', status='$status', deskripsi='$deskripsi' WHERE id='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.location.href = 'form_kegiatan.php?edit=$id';
    </script>";
}
?>
