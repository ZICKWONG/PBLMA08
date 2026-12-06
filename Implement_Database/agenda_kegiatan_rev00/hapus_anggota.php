<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menghapus data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];
$result = mysqli_query($koneksi, "DELETE FROM anggota WHERE id='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Data');
        window.location.href = 'anggota.php';
    </script>";
}
?>
