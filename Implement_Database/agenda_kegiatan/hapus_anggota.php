<?php
// hapus_anggota.php — DELETE dari tabel `anggota` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: anggota.php');
    exit;
}

$result = mysqli_query($koneksi, "DELETE FROM anggota WHERE id=$id");

if ($result) {
    set_flash('Anggota dihapus.');
} else {
    set_flash('Gagal menghapus data: ' . mysqli_error($koneksi), 'error');
}

header('Location: anggota.php');
exit;
