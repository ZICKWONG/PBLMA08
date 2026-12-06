<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
$password = $_POST['password'];
$role     = $_POST['role'];

// role hanya boleh admin atau anggota
if ($role != 'admin') {
    $role = 'anggota';
}

// cek input kosong
if ($username == '' || $password == '') {
    header("Location: login.php?view=$role&pesan=kosong");
    exit;
}

// cari user berdasarkan username ATAU email, dan role harus cocok
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE (username='$username' OR email='$username') AND role='$role'");
$data  = mysqli_fetch_assoc($query);

// password di database sudah di-hash, jadi dicek pakai password_verify()
if ($data && password_verify($password, $data['password'])) {
    $_SESSION['id']       = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['email']    = $data['email'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['role']     = $data['role'];

    // "Ingat saya" -> simpan username di cookie selama 7 hari
    if (isset($_POST['remember'])) {
        setcookie('remember_user', $data['username'], time() + (7 * 24 * 3600), '/');
    } else {
        setcookie('remember_user', '', time() - 3600, '/');
    }

    header("Location: dashboard.php");
} else {
    header("Location: login.php?view=$role&pesan=gagal");
}
?>
