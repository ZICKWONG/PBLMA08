<?php
// laporan.php — Laporan Kegiatan: rekap + total otomatis dari database
include 'koneksi.php';
include 'functions.php';
require_login();

$mulai   = $_GET['mulai'] ?? '';
$akhir   = $_GET['akhir'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$status   = $_GET['status'] ?? '';
$tampil   = isset($_GET['tampil']);

$where = "1=1";
if ($tampil) {
    if ($mulai !== '') {
        $m = mysqli_real_escape_string($koneksi, $mulai);
        $where .= " AND k.tanggal >= '$m'";
    }
    if ($akhir !== '') {
        $a = mysqli_real_escape_string($koneksi, $akhir);
        $where .= " AND k.tanggal <= '$a'";
    }
    if ($kategori !== '') {
        $kat = mysqli_real_escape_string($koneksi, $kategori);
        $where .= " AND k.kategori = '$kat'";
    }
    if ($status !== '') {
        $st = mysqli_real_escape_string($koneksi, $status);
        $where .= " AND k.status = '$st'";
    }
}

// Rekap: kegiatan + jumlah peserta (COUNT dari tabel peserta — dihitung otomatis)
$data = mysqli_query(
    $koneksi,
    "SELECT k.*, COUNT(p.id) AS jml_peserta
     FROM kegiatan k
     LEFT JOIN peserta p ON p.kegiatan_id = k.id
     WHERE $where
     GROUP BY k.id
     ORDER BY k.tanggal ASC, k.jam ASC"
);

$rows = [];
$totalPeserta = 0;
while ($r = mysqli_fetch_assoc($data)) {
    $rows[] = $r;
    $totalPeserta += (int)$r['jml_peserta'];
}
$totalKegiatan = count($rows);

$active = 'laporan';
include 'header.php';
?>

  <h2 class="page-heading">Laporan Kegiatan</h2>

  <!-- Filter -->
  <form class="filter-bar" method="GET" action="laporan.php">
    <span class="filter-label">Periode:</span>
    <input type="date" name="mulai" class="input input--date" value="<?= e($mulai) ?>" />
    <span class="filter-label">s.d.</span>
    <input type="date" name="akhir" class="input input--date" value="<?= e($akhir) ?>" />

    <span class="filter-label">Kategori:</span>
    <select name="kategori" class="input">
      <option value="">Semua</option>
      <?php foreach (['Seminar','Rapat','Lomba','Sosial','Latihan'] as $k): ?>
        <option <?= $kategori === $k ? 'selected' : '' ?>><?= e($k) ?></option>
      <?php endforeach; ?>
    </select>

    <span class="filter-label">Status:</span>
    <select name="status" class="input">
      <option value="">Semua</option>
      <?php foreach (['Direncanakan','Berlangsung','Selesai','Dibatalkan'] as $s): ?>
        <option <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit" name="tampil" value="1" class="btn btn-primary">Tampilkan</button>
  </form>

  <h3 class="sub-heading">Tabel Rekap</h3>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th class="col-narrow">No</th>
          <th>Nama Kegiatan</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Jumlah Peserta</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr class="empty-row"><td colspan="6">Tidak ada data untuk filter ini.</td></tr>
        <?php else: $no = 1; foreach ($rows as $r): ?>
          <tr>
            <td class="col-narrow"><?= $no++ ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['kategori']) ?></td>
            <td><?= e(format_tanggal($r['tanggal'])) ?></td>
            <td><?= e($r['status']) ?></td>
            <td><?= (int)$r['jml_peserta'] ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
      <?php if (!empty($rows)): ?>
      <tfoot>
        <tr>
          <td colspan="5">Total kegiatan: <?= $totalKegiatan ?></td>
          <td><?= $totalPeserta ?></td>
        </tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>

  <p class="footnote">Angka rekap dihitung dari data aplikasi, bukan diketik manual.</p>

<?php include 'footer.php'; ?>
