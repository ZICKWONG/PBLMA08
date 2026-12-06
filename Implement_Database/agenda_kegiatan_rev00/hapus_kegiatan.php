<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menghapus data
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

// peserta kegiatan ini ikut terhapus otomatis (ON DELETE CASCADE)
$id = (int)$_GET['id'];
$result = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Data');
        window.location.href = 'kegiatan.php';
    </script>";
}
?>
