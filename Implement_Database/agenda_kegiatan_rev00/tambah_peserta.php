<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menambah peserta
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$kegiatan_id = (int)$_POST['kegiatan_id'];
$anggota_id  = (int)$_POST['anggota_id'];

if ($kegiatan_id == 0 || $anggota_id == 0) {
    echo "<script>
        alert('Pilih kegiatan dan anggota terlebih dahulu');
        window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
    </script>";
    exit;
}

$input = mysqli_query($koneksi, "INSERT INTO peserta (kegiatan_id, anggota_id, kehadiran) VALUES('$kegiatan_id', '$anggota_id', 'Belum')");

if ($input) {
    echo "<script>
        alert('Peserta Berhasil Ditambahkan');
        window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menambah Peserta (mungkin sudah terdaftar)');
        window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
    </script>";
}
?>
