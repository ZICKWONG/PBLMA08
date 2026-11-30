<?php
// ubah_kegiatan.php — UPDATE tabel `kegiatan` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kegiatan.php');
    exit;
}

$id        = (int)($_POST['id'] ?? 0);
$nama      = trim($_POST['nama'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$tanggal   = trim($_POST['tanggal'] ?? '');
$jam       = trim($_POST['jam'] ?? '');
$lokasi    = trim($_POST['lokasi'] ?? '');
$pic       = trim($_POST['pic'] ?? '');
$status    = trim($_POST['status'] ?? 'Direncanakan');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($id <= 0 || $nama === '' || $kategori === '' || $tanggal === '' || $jam === '' || $lokasi === '' || $pic === '') {
    set_flash('Lengkapi field wajib terlebih dahulu.', 'error');
    header('Location: form_kegiatan.php');
    exit;
}

$nama      = mysqli_real_escape_string($koneksi, $nama);
$kategori  = mysqli_real_escape_string($koneksi, $kategori);
$tanggal   = mysqli_real_escape_string($koneksi, $tanggal);
$jam       = mysqli_real_escape_string($koneksi, $jam);
$lokasi    = mysqli_real_escape_string($koneksi, $lokasi);
$pic       = mysqli_real_escape_string($koneksi, $pic);
$status    = mysqli_real_escape_string($koneksi, $status);
$deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

$result = mysqli_query(
    $koneksi,
    "UPDATE kegiatan SET nama='$nama', kategori='$kategori', tanggal='$tanggal', jam='$jam',
     lokasi='$lokasi', pic='$pic', status='$status', deskripsi='$deskripsi'
     WHERE id=$id"
);

if ($result) {
    set_flash('Perubahan kegiatan disimpan.');
} else {
    set_flash('Gagal mengubah data: ' . mysqli_error($koneksi), 'error');
}

header('Location: kegiatan.php');
exit;
