<?php
// hapus_peserta.php — DELETE dari tabel `peserta` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

$id      = (int)($_GET['id'] ?? 0);
$kegiatan = (int)($_GET['kegiatan'] ?? 0);

if ($id <= 0) {
    header('Location: peserta.php');
    exit;
}

$result = mysqli_query($koneksi, "DELETE FROM peserta WHERE id=$id");

if ($result) {
    set_flash('Peserta dihapus.');
} else {
    set_flash('Gagal menghapus peserta: ' . mysqli_error($koneksi), 'error');
}

header("Location: peserta.php?kegiatan=$kegiatan");
exit;
