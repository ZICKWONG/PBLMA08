<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh menyimpan kehadiran
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$kegiatan_id = (int)$_POST['kegiatan_id'];

// kehadiran dikirim dalam bentuk array: kehadiran[id_peserta] = 'Hadir' / 'Belum' / 'Tidak Hadir'
if (isset($_POST['kehadiran'])) {
    foreach ($_POST['kehadiran'] as $id => $hadir) {
        $id    = (int)$id;
        $hadir = mysqli_real_escape_string($koneksi, $hadir);
        mysqli_query($koneksi, "UPDATE peserta SET kehadiran='$hadir' WHERE id='$id'");
    }
}

echo "<script>
    alert('Kehadiran Berhasil Disimpan');
    window.location.href = 'peserta.php?kegiatan=$kegiatan_id';
</script>";
?>
