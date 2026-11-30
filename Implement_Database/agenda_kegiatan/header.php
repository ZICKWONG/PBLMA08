<?php
// header.php — topbar + sidebar (dipakai semua halaman utama)
// $active = kunci menu aktif: dashboard | kegiatan | anggota | peserta | laporan
if (!isset($active)) $active = '';
$u = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agenda Kegiatan Organisasi Mahasiswa</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- ==================== HEADER / TOPBAR ==================== -->
  <header class="topbar">
    <div class="topbar-left">
      <div class="logo-box">
        <img src="logo.png" alt="Logo PBL-IF MA08" />
      </div>
      <h1 class="app-title">Agenda Kegiatan Organisasi Mahasiswa</h1>
    </div>

    <div class="topbar-center">
      <form action="kegiatan.php" method="GET" style="display:flex;gap:8px;flex:1;">
        <input
          type="text"
          name="q"
          class="input"
          placeholder="Cari kegiatan..."
          value="<?= e($_GET['q'] ?? '') ?>"
          autocomplete="off"
        />
        <button type="submit" class="btn btn-primary">Cari</button>
      </form>
    </div>

    <div class="topbar-right">
      <button type="button" class="btn" id="btnProfil">Profil</button>
    </div>
  </header>

  <div class="layout">
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar">
      <p class="sidebar-title">MENU</p>
      <nav class="menu">
        <a class="menu-item <?= $active === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
        <a class="menu-item <?= $active === 'kegiatan' ? 'active' : '' ?>" href="kegiatan.php">Kegiatan</a>
        <a class="menu-item <?= $active === 'anggota' ? 'active' : '' ?>" href="anggota.php">Anggota</a>
        <a class="menu-item <?= $active === 'peserta' ? 'active' : '' ?>" href="peserta.php">Peserta</a>
        <a class="menu-item <?= $active === 'laporan' ? 'active' : '' ?>" href="laporan.php">Laporan</a>
      </nav>
    </aside>

    <!-- ==================== KONTEN UTAMA ==================== -->
    <main class="content">
