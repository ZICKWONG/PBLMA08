<?php
// daftar_aksi.php — pendaftaran akun anggota baru → tabel `users`
if (session_status() === PHP_SESSION_NONE) session_start();
include 'koneksi.php';

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || strlen($password) < 4) {
    header("Location: login.php?view=daftar&err=" . urlencode('Lengkapi semua data (password min. 4 karakter).'));
    exit;
}

// Cek duplikat
$u = mysqli_real_escape_string($koneksi, $username);
$m = mysqli_real_escape_string($koneksi, $email);
$cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username='$u' OR email='$m' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    header("Location: login.php?view=daftar&err=" . urlencode('Username atau email sudah terdaftar.'));
    exit;
}

// Simpan (password di-hash otomatis)
$hash = password_hash($password, PASSWORD_DEFAULT);
$nama = mysqli_real_escape_string($koneksi, $username);
mysqli_query($koneksi, "INSERT INTO users (username, email, password, role, nama) VALUES ('$u', '$m', '" . mysqli_real_escape_string($koneksi, $hash) . "', 'anggota', '$nama')");

header("Location: login.php?view=anggota&u=" . urlencode($username));
exit;
