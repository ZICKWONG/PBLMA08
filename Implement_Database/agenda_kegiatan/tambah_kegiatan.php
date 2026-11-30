<?php
// tambah_kegiatan.php — INSERT ke tabel `kegiatan` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kegiatan.php');
    exit;
}

$nama      = trim($_POST['nama'] ?? '');
$kategori  = trim($_POST['kategori'] ?? '');
$tanggal   = trim($_POST['tanggal'] ?? '');
$jam       = trim($_POST['jam'] ?? '');
$lokasi    = trim($_POST['lokasi'] ?? '');
$pic       = trim($_POST['pic'] ?? '');
$status    = trim($_POST['status'] ?? 'Direncanakan');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($nama === '' || $kategori === '' || $tanggal === '' || $jam === '' || $lokasi === '' || $pic === '') {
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

$input = mysqli_query(
    $koneksi,
    "INSERT INTO kegiatan (nama, kategori, tanggal, jam, lokasi, pic, status, deskripsi)
     VALUES ('$nama', '$kategori', '$tanggal', '$jam', '$lokasi', '$pic', '$status', '$deskripsi')"
);

if ($input) {
    set_flash('Kegiatan baru ditambahkan.');
} else {
    set_flash('Gagal menyimpan data: ' . mysqli_error($koneksi), 'error');
}

header('Location: kegiatan.php');
exit;
