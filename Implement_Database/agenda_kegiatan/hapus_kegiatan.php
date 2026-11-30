<?php
// hapus_kegiatan.php — DELETE dari tabel `kegiatan` (admin only)
// Peserta ikut terhapus otomatis (ON DELETE CASCADE)
include 'koneksi.php';
include 'functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: kegiatan.php');
    exit;
}

$result = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id=$id");

if ($result) {
    set_flash('Kegiatan dihapus.');
} else {
    set_flash('Gagal menghapus data: ' . mysqli_error($koneksi), 'error');
}

header('Location: kegiatan.php');
exit;
