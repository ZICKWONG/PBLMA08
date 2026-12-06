<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
$email    = mysqli_real_escape_string($koneksi, trim($_POST['email']));
$password = $_POST['password'];

// cek input kosong & panjang password
if ($username == '' || $email == '' || strlen($password) < 4) {
    header("Location: login.php?view=daftar&pesan=kosong");
    exit;
}

// cek username / email sudah dipakai atau belum
$cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username='$username' OR email='$email'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: login.php?view=daftar&pesan=terdaftar");
    exit;
}

// password di-hash sebelum disimpan
$hash = password_hash($password, PASSWORD_DEFAULT);

$input = mysqli_query($koneksi, "INSERT INTO users (username, email, password, role, nama) VALUES('$username', '$email', '$hash', 'anggota', '$username')");

if ($input) {
    echo "<script>
        alert('Pendaftaran Berhasil, silakan login');
        window.location.href = 'login.php?view=anggota';
    </script>";
} else {
    echo "<script>
        alert('Pendaftaran Gagal');
        window.location.href = 'login.php?view=daftar';
    </script>";
}
?>
