<?php
// header.php — dipanggil di awal setiap halaman utama
// sebelum include file ini, halaman wajib memanggil: session_start(); include 'koneksi.php';

// cek login, kalau belum login kembali ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// menu yang sedang aktif (diisi dari masing-masing halaman)
if (!isset($halaman)) {
    $halaman = '';
}

// nama bulan untuk format tanggal, contoh: 12 Okt 2026
$bulan = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <title>Agenda Kegiatan Organisasi Mahasiswa</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      color: #111827;
      background-color: #fff;
    }

    /* Navbar */
    .topbar {
      min-height: 81px;
      padding: 10px 8px;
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
    .cari-atas {
      width: 360px;
    }

    /* Sidebar */
    .sidebar {
      width: 229px;
      min-height: calc(100vh - 81px);
      background-color: #f3f4f6;
      border-right: 1px solid #e5e7eb;
      padding: 20px 16px;
    }
    .sidebar-title {
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1.5px;
      margin-bottom: 12px;
    }
    .menu-item {
      display: block;
      background-color: #fff;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      padding: 11px 14px;
      margin-bottom: 11px;
      font-size: 15px;
      font-weight: 700;
      color: #111827;
      text-decoration: none;
    }
    .menu-item:hover {
      background-color: #f9fafb;
      color: #111827;
    }
    .menu-item.active {
      background-color: #e8ecf3;
      border-left: 3px solid #111827;
    }

    /* Konten */
    .konten {
      padding: 30px 32px;
    }
    .judul-halaman {
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 24px;
    }
    .sub-judul {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 14px;
    }

    /* Tombol & input */
    .btn {
      font-weight: 700;
      border-radius: 8px;
      padding: 8px 16px;
    }
    .btn-sm {
      font-size: 14px;
      border-radius: 6px;
      padding: 5px 11px;
    }
    .btn-dark {
      background-color: #111827;
      border-color: #111827;
    }
    .btn-light {
      background-color: #fff;
      border: 1px solid #d1d5db;
      color: #111827;
    }
    .btn-light:hover {
      background-color: #f3f4f6;
    }
    .form-control,
    .form-select {
      border-radius: 8px;
      border-color: #d1d5db;
      padding-top: 8px;
      padding-bottom: 8px;
    }

    /* Tabel */
    .tabel-wrap {
      border: 1px solid #d1d5db;
      border-radius: 8px;
      overflow-x: auto;
    }
    .tabel {
      margin-bottom: 0;
    }
    .tabel > :not(:first-child) {
      border-top: 0; /* hilangkan garis tebal bawaan Bootstrap di bawah header */
    }
    .tabel thead th {
      border-bottom: 1px solid #d1d5db;
    }
    .tabel th {
      background-color: #f3f4f6;
      font-weight: 700;
      padding: 13px 15px;
    }
    .tabel td {
      padding: 12px 15px;
      vertical-align: middle;
    }
    .tabel th,
    .tabel td {
      border-right: 1px solid #e5e7eb;
    }
    .tabel th:last-child,
    .tabel td:last-child {
      border-right: 0;
    }
    .tabel tbody tr:nth-child(even) td {
      background-color: #f9fafb;
    }
    .tabel tbody tr:last-child td {
      border-bottom: 0;
    }
    .tabel tfoot td {
      background-color: #f3f4f6;
      font-weight: 700;
      border-top: 1px solid #d1d5db;
      border-bottom: 0;
    }
    .baris-kosong td {
      text-align: center;
      font-style: italic;
      color: #6b7280;
    }

    /* Panel filter */
    .panel-filter {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      gap: 16px;
      background-color: #f3f4f6;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 16px;
    }
    .panel-filter label {
      font-size: 14px;
      font-weight: 700;
    }
    .panel-filter .form-select {
      font-size: 14px;
      font-weight: 700;
      margin-top: 4px;
    }

    /* Pagination */
    .pagination .page-link {
      min-width: 37px;
      text-align: center;
      margin: 0 4px;
      border: 1px solid #d1d5db;
      border-radius: 6px !important;
      color: #111827;
      font-weight: 700;
    }
    .pagination .active .page-link {
      background-color: #111827;
      border-color: #111827;
      color: #fff;
    }
    .pagination .disabled .page-link {
      color: #9ca3af;
    }

    /* Modal profil */
    .profil-avatar {
      width: 74px;
      height: 74px;
      border: 1px solid #e5e7eb;
      border-radius: 50%;
      background-color: #f9fafb;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin: 0 auto 12px;
    }
    .profil-avatar img {
      width: 80px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top topbar">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
        <div class="logo-box"><img src="logo.png" alt="Logo PBL-IF MA08"></div>
        <span class="judul-app">Agenda Kegiatan Organisasi Mahasiswa</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <div class="ms-auto d-flex align-items-center">
          <form class="d-flex me-3" action="kegiatan.php" method="GET">
            <input type="text" class="form-control cari-atas me-2" name="q" placeholder="Cari kegiatan..." autocomplete="off">
            <button type="submit" class="btn btn-dark">Cari</button>
          </form>
          <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalProfil">Profil</button>
        </div>
      </div>
    </div>
  </nav>

  <div class="row g-0">
    <!-- Sidebar -->
    <div class="col-auto sidebar">
      <p class="sidebar-title">MENU</p>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="menu-item <?php if ($halaman == 'dashboard') echo 'active'; ?>" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="menu-item <?php if ($halaman == 'kegiatan') echo 'active'; ?>" href="kegiatan.php">Kegiatan</a>
        </li>
        <li class="nav-item">
          <a class="menu-item <?php if ($halaman == 'anggota') echo 'active'; ?>" href="anggota.php">Anggota</a>
        </li>
        <li class="nav-item">
          <a class="menu-item <?php if ($halaman == 'peserta') echo 'active'; ?>" href="peserta.php">Peserta</a>
        </li>
        <li class="nav-item">
          <a class="menu-item <?php if ($halaman == 'laporan') echo 'active'; ?>" href="laporan.php">Laporan</a>
        </li>
      </ul>
    </div>

    <!-- Konten Utama -->
    <div class="col konten">
