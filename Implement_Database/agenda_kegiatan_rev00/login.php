<?php
session_start();

// kalau sudah login langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

// tampilan yang dibuka: anggota | admin | daftar
$view  = isset($_GET['view']) ? $_GET['view'] : 'anggota';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

// username dari cookie "Ingat saya"
$ingat = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <title>Login — Agenda Kegiatan Organisasi Mahasiswa</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      color: #111827;
      background-color: #f3f4f6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .auth-topbar {
      min-height: 81px;
      padding: 10px 20px;
    }
    .logo-box {
      width: 58px;
      height: 58px;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin-right: 14px;
    }
    .logo-box img {
      width: 64px; /* gambar logo punya ruang kosong, jadi dibuat sedikit lebih besar */
    }
    .judul-app {
      font-size: 17px;
      font-weight: 700;
      color: #111827;
      white-space: normal;
    }
    .auth-main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 52px 16px;
    }
    .auth-card {
      width: 430px;
      max-width: 100%;
      background-color: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      padding: 32px;
    }
    .auth-avatar {
      width: 74px;
      height: 74px;
      border: 1px solid #e5e7eb;
      border-radius: 50%;
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin: 0 auto 14px;
    }
    .auth-avatar img {
      width: 80px;
    }
    .auth-title {
      font-size: 23px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 6px;
    }
    .auth-subtitle {
      font-size: 14px;
      color: #6b7280;
      text-align: center;
      margin-bottom: 0;
    }
    .form-label {
      font-size: 14px;
      font-weight: 700;
      margin-top: 18px;
    }
    .form-control {
      border-radius: 8px;
      border-color: #d1d5db;
      padding-top: 9px;
      padding-bottom: 9px;
    }
    .pass-wrap {
      position: relative;
    }
    .pass-wrap .form-control {
      padding-right: 110px;
    }
    .btn-lihat {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: 0;
      background: none;
      font-size: 14px;
      font-weight: 700;
      color: #6b7280;
      text-decoration: underline;
    }
    .auth-link {
      font-size: 14px;
      color: #1d4ed8;
      text-decoration: none;
    }
    .auth-link:hover {
      text-decoration: underline;
    }
    .btn-masuk {
      width: 100%;
      height: 48px;
      background-color: #111827;
      border-color: #111827;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 700;
    }
    .auth-error {
      font-size: 14px;
      color: #dc2626;
      margin-bottom: 10px;
    }
    .auth-bottom {
      font-size: 13px;
      color: #6b7280;
      text-align: center;
      padding: 14px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-light bg-white border-bottom auth-topbar">
    <div class="d-flex align-items-center">
      <div class="logo-box"><img src="logo.png" alt="Logo PBL-IF MA08"></div>
      <span class="judul-app">Aplikasi Agenda Kegiatan Organisasi Mahasiswa</span>
    </div>
  </nav>

  <div class="auth-main">
    <div class="auth-card">
      <div class="auth-avatar">
        <img src="logo.png" alt="Logo PBL-IF MA08">
      </div>

      <?php if ($view == 'admin') { ?>
        <!-- ===== Login Admin ===== -->
        <h2 class="auth-title">Login Admin</h2>
        <p class="auth-subtitle">Masuk untuk mengelola data</p>

        <form action="login_aksi.php" method="POST">
          <input type="hidden" name="role" value="admin">

          <label for="username" class="form-label">Username / Email</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username atau email" value="<?php echo htmlspecialchars($ingat); ?>">

          <label for="password" class="form-label">Password</label>
          <div class="pass-wrap">
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••">
            <button type="button" class="btn-lihat" onclick="lihatPassword('password', this)">Lihat</button>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" <?php if ($ingat != '') echo 'checked'; ?>>
              <label class="form-check-label" for="remember" style="font-size:14px;">Ingat saya</label>
            </div>
            <a href="#" class="auth-link" onclick="alert('Hubungi admin untuk reset password.'); return false;">Lupa password?</a>
          </div>

          <?php if ($pesan == 'gagal') { ?>
            <p class="auth-error">Username atau password salah.</p>
          <?php } elseif ($pesan == 'kosong') { ?>
            <p class="auth-error">Username/email dan password wajib diisi.</p>
          <?php } ?>

          <button type="submit" class="btn btn-dark btn-masuk">Masuk</button>
        </form>

        <div class="text-center mt-4">
          <a href="login.php?view=anggota" class="auth-link">Bukan admin? <strong>Masuk sebagai anggota</strong></a>
        </div>

      <?php } elseif ($view == 'daftar') { ?>
        <!-- ===== Daftar Akun Anggota ===== -->
        <h2 class="auth-title">Daftar Akun Anggota</h2>

        <form action="daftar_aksi.php" method="POST">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username">

          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email">

          <label for="password" class="form-label">Password</label>
          <div class="pass-wrap mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 4 karakter">
            <button type="button" class="btn-lihat" onclick="lihatPassword('password', this)">Lihat</button>
          </div>

          <?php if ($pesan == 'kosong') { ?>
            <p class="auth-error">Lengkapi semua data (password min. 4 karakter).</p>
          <?php } elseif ($pesan == 'terdaftar') { ?>
            <p class="auth-error">Username atau email sudah terdaftar.</p>
          <?php } ?>

          <button type="submit" class="btn btn-dark btn-masuk">Daftar</button>
        </form>

        <div class="text-center mt-4">
          <a href="login.php?view=anggota" class="auth-link">Sudah punya akun? <strong>Masuk</strong></a>
        </div>

      <?php } else { ?>
        <!-- ===== Login Anggota ===== -->
        <h2 class="auth-title">Login Anggota</h2>

        <form action="login_aksi.php" method="POST">
          <input type="hidden" name="role" value="anggota">

          <label for="username" class="form-label">Username / Email</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username atau email" value="<?php echo htmlspecialchars($ingat); ?>">

          <label for="password" class="form-label">Password</label>
          <div class="pass-wrap">
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••">
            <button type="button" class="btn-lihat" onclick="lihatPassword('password', this)">Lihat</button>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" <?php if ($ingat != '') echo 'checked'; ?>>
              <label class="form-check-label" for="remember" style="font-size:14px;">Ingat saya</label>
            </div>
            <a href="#" class="auth-link" onclick="alert('Hubungi admin untuk reset password.'); return false;">Lupa password?</a>
          </div>

          <?php if ($pesan == 'gagal') { ?>
            <p class="auth-error">Username atau password salah.</p>
          <?php } elseif ($pesan == 'kosong') { ?>
            <p class="auth-error">Username/email dan password wajib diisi.</p>
          <?php } ?>

          <button type="submit" class="btn btn-dark btn-masuk">Masuk</button>
        </form>

        <div class="text-center mt-4 d-flex flex-column gap-2">
          <a href="login.php?view=daftar" class="auth-link">Belum punya akun? <strong>Daftar</strong></a>
          <a href="login.php?view=admin" class="auth-link">Pengelola? <strong>Masuk sebagai admin</strong></a>
        </div>
      <?php } ?>
    </div>
  </div>

  <footer class="bg-white border-top auth-bottom">© 2026 Aplikasi Agenda Kegiatan Organisasi Mahasiswa</footer>

  <script>
    // tombol "Lihat" untuk menampilkan / menyembunyikan password
    function lihatPassword(id, tombol) {
      const input = document.getElementById(id);
      if (input.type == 'password') {
        input.type = 'text';
        tombol.textContent = 'Sembunyikan';
      } else {
        input.type = 'password';
        tombol.textContent = 'Lihat';
      }
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
