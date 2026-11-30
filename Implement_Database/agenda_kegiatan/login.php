<?php
// login.php — layar login Anggota / Admin / Daftar (sesuai wireframe)
if (session_status() === PHP_SESSION_NONE) session_start();
include 'functions.php'; // untuk helper e()
if (!empty($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

$view = $_GET['view'] ?? 'anggota'; // anggota | admin | daftar
$view = in_array($view, ['anggota', 'admin', 'daftar']) ? $view : 'anggota';
$err  = $_GET['err'] ?? '';
$prefill = $_GET['u'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- ==================== LAYAR LOGIN ==================== -->
  <div class="auth-screen" id="authScreen">
    <header class="auth-topbar">
      <div class="logo-box">
        <img src="logo.png" alt="Logo PBL-IF MA08" />
      </div>
      <h1 class="app-title">Aplikasi Agenda Kegiatan Organisasi Mahasiswa</h1>
    </header>

    <main class="auth-main">

      <!-- ----- Login Anggota ----- -->
      <section class="auth-card" <?= $view !== 'anggota' ? 'hidden' : '' ?>>
        <div class="auth-avatar">
          <img src="logo.png" alt="Logo PBL-IF MA08" />
        </div>
        <h2 class="auth-title">Login Anggota</h2>

        <form class="auth-form" method="POST" action="login_aksi.php" novalidate>
          <input type="hidden" name="role" value="anggota" />
          <label class="auth-label" for="loginAnggotaUser">Username / Email</label>
          <input
            type="text"
            id="loginAnggotaUser"
            name="username"
            class="input"
            placeholder="Masukkan username atau email"
            value="<?= e($view === 'anggota' ? $prefill : '') ?>"
            autocomplete="username"
          />

          <label class="auth-label" for="loginAnggotaPass">Password</label>
          <div class="auth-pass-wrap">
            <input
              type="password"
              id="loginAnggotaPass"
              name="password"
              class="input"
              placeholder="••••••••"
              autocomplete="current-password"
            />
            <button type="button" class="auth-lihat" data-target="loginAnggotaPass">Lihat</button>
          </div>

          <div class="auth-row">
            <label class="auth-check">
              <input type="checkbox" name="remember" value="1" /> Ingat saya
            </label>
            <a class="auth-link" href="javascript:void(0)" onclick="alert('Hubungi admin untuk reset password (fitur dummy).')">Lupa password?</a>
          </div>

          <!-- Pesan error merah di atas tombol Masuk -->
          <?php if ($err && $view === 'anggota'): ?>
          <p class="auth-error"><?= e($err) ?></p>
          <?php else: ?>
          <p class="auth-error" hidden>Username atau password salah.</p>
          <?php endif; ?>

          <button type="submit" class="auth-submit">Masuk</button>
        </form>

        <div class="auth-footer-links">
          <a class="auth-link" href="login.php?view=daftar">Belum punya akun? <strong>Daftar</strong></a>
          <a class="auth-link" href="login.php?view=admin">Pengelola? <strong>Masuk sebagai admin</strong></a>
        </div>
      </section>

      <!-- ----- Login Admin ----- -->
      <section class="auth-card" <?= $view !== 'admin' ? 'hidden' : '' ?>>
        <div class="auth-avatar">
          <img src="logo.png" alt="Logo PBL-IF MA08" />
        </div>
        <h2 class="auth-title">Login Admin</h2>
        <p class="auth-subtitle">Masuk untuk mengelola data</p>

        <form class="auth-form" method="POST" action="login_aksi.php" novalidate>
          <input type="hidden" name="role" value="admin" />
          <label class="auth-label" for="loginAdminUser">Username / Email</label>
          <input
            type="text"
            id="loginAdminUser"
            name="username"
            class="input"
            placeholder="Masukkan username atau email"
            value="<?= e($view === 'admin' ? $prefill : '') ?>"
            autocomplete="username"
          />

          <label class="auth-label" for="loginAdminPass">Password</label>
          <div class="auth-pass-wrap">
            <input
              type="password"
              id="loginAdminPass"
              name="password"
              class="input"
              placeholder="••••••••"
              autocomplete="current-password"
            />
            <button type="button" class="auth-lihat" data-target="loginAdminPass">Lihat</button>
          </div>

          <div class="auth-row">
            <label class="auth-check">
              <input type="checkbox" name="remember" value="1" /> Ingat saya
            </label>
            <a class="auth-link" href="javascript:void(0)" onclick="alert('Hubungi admin untuk reset password (fitur dummy).')">Lupa password?</a>
          </div>

          <!-- Pesan error merah di atas tombol Masuk -->
          <?php if ($err && $view === 'admin'): ?>
          <p class="auth-error"><?= e($err) ?></p>
          <?php else: ?>
          <p class="auth-error" hidden>Username atau password salah.</p>
          <?php endif; ?>

          <button type="submit" class="auth-submit">Masuk</button>
        </form>

        <div class="auth-footer-links">
          <a class="auth-link" href="login.php?view=anggota">Bukan admin? <strong>Masuk sebagai anggota</strong></a>
        </div>
      </section>

      <!-- ----- Daftar Anggota ----- -->
      <section class="auth-card" <?= $view !== 'daftar' ? 'hidden' : '' ?>>
        <div class="auth-avatar">
          <img src="logo.png" alt="Logo PBL-IF MA08" />
        </div>
        <h2 class="auth-title">Daftar Akun Anggota</h2>

        <form class="auth-form" method="POST" action="daftar_aksi.php" novalidate>
          <label class="auth-label" for="daftarUsername">Username</label>
          <input type="text" id="daftarUsername" name="username" class="input" placeholder="Masukkan username" autocomplete="username" />

          <label class="auth-label" for="daftarEmail">Email</label>
          <input type="email" id="daftarEmail" name="email" class="input" placeholder="Masukkan email" autocomplete="email" />

          <label class="auth-label" for="daftarPass">Password</label>
          <div class="auth-pass-wrap">
            <input type="password" id="daftarPass" name="password" class="input" placeholder="Minimal 4 karakter" autocomplete="new-password" />
            <button type="button" class="auth-lihat" data-target="daftarPass">Lihat</button>
          </div>

          <?php if ($err && $view === 'daftar'): ?>
          <p class="auth-error"><?= e($err) ?></p>
          <?php else: ?>
          <p class="auth-error" hidden>Lengkapi semua data dengan benar.</p>
          <?php endif; ?>

          <button type="submit" class="auth-submit">Daftar</button>
        </form>

        <div class="auth-footer-links">
          <a class="auth-link" href="login.php?view=anggota">Sudah punya akun? <strong>Masuk</strong></a>
        </div>
      </section>

    </main>

    <footer class="auth-bottom">© 2026 Aplikasi Agenda Kegiatan Organisasi Mahasiswa</footer>
  </div>

  <script>
    // Tombol "Lihat" / sembunyikan password
    document.querySelectorAll('.auth-lihat').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.dataset.target);
        var showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        btn.textContent = showing ? 'Lihat' : 'Sembunyikan';
      });
    });
  </script>
</body>
</html>
