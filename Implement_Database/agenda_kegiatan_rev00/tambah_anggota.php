<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menambah data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$nim     = mysqli_real_escape_string($koneksi, $_POST['nim']);
$nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
$jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

$input = mysqli_query($koneksi, "INSERT INTO anggota (nim, nama, jabatan) VALUES('$nim', '$nama', '$jabatan')");

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data (NIM mungkin sudah terdaftar)');
        window.location.href = 'anggota.php';
    </script>";
}
?>
