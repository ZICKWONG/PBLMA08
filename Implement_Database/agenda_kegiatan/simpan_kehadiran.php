<?php
// simpan_kehadiran.php — UPDATE kolom `kehadiran` di tabel `peserta` (admin only)
include 'koneksi.php';
include 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: peserta.php');
    exit;
}

$kegiatan = (int)($_POST['kegiatan'] ?? 0);
$allowed  = ['Hadir', 'Belum', 'Tidak Hadir'];

// Mode 1: satu baris (dari dropdown)
if (!empty($_POST['peserta_id'])) {
    $id     = (int)$_POST['peserta_id'];
    $nilai  = $_POST['kehadiran'] ?? '';
    if (in_array($nilai, $allowed, true)) {
        $nilaiE = mysqli_real_escape_string($koneksi, $nilai);
        mysqli_query($koneksi, "UPDATE peserta SET kehadiran='$nilaiE' WHERE id=$id");
        set_flash('Kehadiran peserta berhasil disimpan.');
    } else {
        set_flash('Nilai kehadiran tidak valid.', 'error');
    }
    header("Location: peserta.php?kegiatan=$kegiatan");
    exit;
}

// Mode 2: banyak baris sekaligus (tombol "Simpan Kehadiran")
if (!empty($_POST['ids']) && !empty($_POST['vals'])) {
    $ids = (array)$_POST['ids'];
    $vals = (array)$_POST['vals'];
    $ok = true;
    foreach ($ids as $i => $pid) {
        $pid = (int)$pid;
        $v = $vals[$i] ?? '';
        if ($pid > 0 && in_array($v, $allowed, true)) {
            $vE = mysqli_real_escape_string($koneksi, $v);
            if (!mysqli_query($koneksi, "UPDATE peserta SET kehadiran='$vE' WHERE id=$pid")) $ok = false;
        }
    }
    set_flash($ok ? 'Kehadiran peserta berhasil disimpan.' : 'Sebagian data gagal disimpan.', $ok ? 'ok' : 'error');
    header("Location: peserta.php?kegiatan=$kegiatan");
    exit;
}

set_flash('Tidak ada data untuk disimpan.', 'error');
header("Location: peserta.php?kegiatan=$kegiatan");
exit;
