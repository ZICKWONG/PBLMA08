<?php
// ubah_anggota.php — UPDATE tabel `anggota` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: anggota.php');
    exit;
}

$id       = (int)($_POST['id'] ?? 0);
$nim      = trim($_POST['nim'] ?? '');
$nama     = trim($_POST['nama'] ?? '');
$jabatan  = trim($_POST['jabatan'] ?? '');

if ($id <= 0 || $nim === '' || $nama === '' || $jabatan === '') {
    set_flash('Lengkapi field wajib terlebih dahulu.', 'error');
    header('Location: anggota.php');
    exit;
}

$nimE    = mysqli_real_escape_string($koneksi, $nim);
$namaE   = mysqli_real_escape_string($koneksi, $nama);
$jabatanE = mysqli_real_escape_string($koneksi, $jabatan);

$result = mysqli_query($koneksi, "UPDATE anggota SET nim='$nimE', nama='$namaE', jabatan='$jabatanE' WHERE id=$id");

if ($result) {
    set_flash('Perubahan anggota disimpan.');
} else {
    set_flash('Gagal mengubah data: ' . mysqli_error($koneksi), 'error');
}

header('Location: anggota.php');
exit;
