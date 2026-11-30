<?php
// tambah_anggota.php — INSERT ke tabel `anggota` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: anggota.php');
    exit;
}

$nim     = trim($_POST['nim'] ?? '');
$nama    = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');

if ($nim === '' || $nama === '' || $jabatan === '') {
    set_flash('Lengkapi field wajib terlebih dahulu.', 'error');
    header('Location: anggota.php');
    exit;
}

$nimE     = mysqli_real_escape_string($koneksi, $nim);
$namaE    = mysqli_real_escape_string($koneksi, $nama);
$jabatanE = mysqli_real_escape_string($koneksi, $jabatan);

// Cek NIM duplikat
$cek = mysqli_query($koneksi, "SELECT id FROM anggota WHERE nim='$nimE' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    set_flash('NIM sudah terdaftar.', 'error');
    header('Location: anggota.php');
    exit;
}

$input = mysqli_query($koneksi, "INSERT INTO anggota (nim, nama, jabatan) VALUES ('$nimE', '$namaE', '$jabatanE')");

if ($input) {
    set_flash('Anggota baru ditambahkan.');
} else {
    set_flash('Gagal menyimpan data: ' . mysqli_error($koneksi), 'error');
}

header('Location: anggota.php');
exit;
