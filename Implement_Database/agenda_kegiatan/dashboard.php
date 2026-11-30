<?php
// dashboard.php — Dashboard: Agenda Terdekat (dari tabel `kegiatan`)
include 'koneksi.php';
include 'functions.php';
require_login();

// Agenda terdekat: status Direncanakan/Berlangsung, tanggal terdekat
$query = mysqli_query(
    $koneksi,
    "SELECT tanggal, jam, nama, lokasi, status FROM kegiatan
     WHERE status IN ('Direncanakan','Berlangsung')
     ORDER BY tanggal ASC, jam ASC LIMIT 5"
);

$active = 'dashboard';
include 'header.php';
?>

  <h2 class="page-heading">Dashboard</h2>
  <h3 class="sub-heading">Agenda Terdekat</h3>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Nama Kegiatan</th>
          <th>Lokasi</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($query) === 0): ?>
          <tr class="empty-row"><td colspan="5">Belum ada agenda.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($query)): ?>
          <tr>
            <td><?= e(format_tanggal($row['tanggal'])) ?></td>
            <td><?= e(format_jam($row['jam'])) ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['lokasi']) ?></td>
            <td><?= e($row['status']) ?></td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>

<?php include 'footer.php'; ?>
