<?php
// tambah_peserta.php — INSERT ke tabel `peserta` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: peserta.php');
    exit;
}

$kegiatan_id = (int)($_POST['kegiatan_id'] ?? 0);
$anggota_id  = (int)($_POST['anggota_id'] ?? 0);

if ($kegiatan_id <= 0 || $anggota_id <= 0) {
    set_flash('Pilih anggota terlebih dahulu.', 'error');
    header("Location: peserta.php&kegiatan=$kegiatan_id");
    exit;
}

// Cek duplikat
$cek = mysqli_query($koneksi, "SELECT id FROM peserta WHERE kegiatan_id=$kegiatan_id AND anggota_id=$anggota_id LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    set_flash('Anggota tersebut sudah menjadi peserta.', 'error');
    header("Location: peserta.php?kegiatan=$kegiatan_id");
    exit;
}

$input = mysqli_query($koneksi, "INSERT INTO peserta (kegiatan_id, anggota_id, kehadiran) VALUES ($kegiatan_id, $anggota_id, 'Belum')");

if ($input) {
    set_flash('Peserta ditambahkan.');
} else {
    set_flash('Gagal menambah peserta: ' . mysqli_error($koneksi), 'error');
}

header("Location: peserta.php?kegiatan=$kegiatan_id");
exit;
