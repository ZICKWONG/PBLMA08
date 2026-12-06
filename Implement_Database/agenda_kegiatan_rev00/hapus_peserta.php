<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menghapus peserta
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$id          = (int)$_GET['id'];
$kegiatan_id = (int)$_GET['kegiatan'];

$result = mysqli_query($koneksi, "DELETE FROM peserta WHERE id='$id'");

if ($result) {
    echo "<script>
        alert('Peserta Berhasil Dihapus');
        window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Peserta');
        window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
    </script>";
}
?>
