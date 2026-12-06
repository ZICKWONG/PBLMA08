<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh mengubah data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id      = (int)$_POST['id'];
$nim     = mysqli_real_escape_string($koneksi, $_POST['nim']);
$nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
$jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

$result = mysqli_query($koneksi, "UPDATE anggota SET nim='$nim', nama='$nama', jabatan='$jabatan' WHERE id='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data (NIM mungkin sudah dipakai)');
        window.location.href = 'anggota.php';
    </script>";
}
?>
