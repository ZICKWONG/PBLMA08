<?php
// login_aksi.php — proses login (cek ke tabel `users`)
if (session_status() === PHP_SESSION_NONE) session_start();
include 'koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? 'anggota'; // anggota | admin
$remember = !empty($_POST['remember']);

$role = in_array($role, ['admin', 'anggota']) ? $role : 'anggota';

if ($username === '' || $password === '') {
    header("Location: login.php?view=$role&err=" . urlencode('Username/email dan password wajib diisi.'));
    exit;
}

// Cari user berdasarkan username ATAU email, role harus cocok
$uname  = mysqli_real_escape_string($koneksi, $username);
$query  = mysqli_query($koneksi, "SELECT * FROM users WHERE (username='$uname' OR email='$uname') AND role='$role' LIMIT 1");
$user   = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    // Login berhasil → simpan sesi
    $_SESSION['user'] = [
        'id'       => $user['id'],
        'username' => $user['username'],
        'email'    => $user['email'],
        'nama'     => $user['nama'],
        'role'     => $user['role'],
    ];

    // "Ingat saya" → cookie username 7 hari (bukan password)
    if ($remember) {
        setcookie('remember_user', $user['username'], time() + 7 * 24 * 3600, '/');
        setcookie('remember_role', $user['role'], time() + 7 * 24 * 3600, '/');
    } else {
        setcookie('remember_user', '', time() - 3600, '/');
        setcookie('remember_role', '', time() - 3600, '/');
    }

    // Berhasil → Dashboard (admin maupun anggota)
    header("Location: dashboard.php");
    exit;
}

// Gagal → pesan error merah di atas tombol Masuk
header("Location: login.php?view=$role&err=" . urlencode('Username atau password salah.'));
exit;
