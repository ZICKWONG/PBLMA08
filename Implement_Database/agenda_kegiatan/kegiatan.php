<?php
// kegiatan.php — Data Kegiatan (cari, filter, pagination, edit/hapus → DB)
include 'koneksi.php';
include 'functions.php';
require_login();

$q       = trim($_GET['q'] ?? '');
$fKat    = $_GET['kategori'] ?? '';
$fStatus = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 4;

// Bangun WHERE dinamis (aman dari SQL injection pakai escape)
$where = "1=1";
if ($q !== '') {
    $qs = mysqli_real_escape_string($koneksi, $q);
    $where .= " AND (nama LIKE '%$qs%' OR lokasi LIKE '%$qs%' OR pic LIKE '%$qs%')";
}
if ($fKat !== '') {
    $fk = mysqli_real_escape_string($koneksi, $fKat);
    $where .= " AND kategori='$fk'";
}
if ($fStatus !== '') {
    $fs = mysqli_real_escape_string($koneksi, $fStatus);
    $where .= " AND status='$fs'";
}

// Hitung total untuk pagination
$hitung = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM kegiatan WHERE $where");
$total  = (int)mysqli_fetch_assoc($hitung)['jml'];
$pages  = max(1, ceil($total / $perPage));
if ($page > $pages) $page = $pages;
$offset = ($page - 1) * $perPage;

$data = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE $where ORDER BY tanggal ASC, jam ASC LIMIT $perPage OFFSET $offset");

$active = 'kegiatan';
include 'header.php';
?>

  <h2 class="page-heading">Data Kegiatan</h2>

  <!-- Baris kontrol -->
  <div class="control-row">
    <div class="control-left">
      <form method="GET" action="kegiatan.php" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input
          type="text"
          name="q"
          class="input"
          style="width:320px;max-width:100%;"
          placeholder="Cari kegiatan (nama, lokasi, PIC)"
          value="<?= e($q) ?>"
        />
        <?php if ($fKat): ?><input type="hidden" name="kategori" value="<?= e($fKat) ?>" /><?php endif; ?>
        <?php if ($fStatus): ?><input type="hidden" name="status" value="<?= e($fStatus) ?>" /><?php endif; ?>
        <button type="submit" class="btn">Cari</button>
      </form>
    </div>
    <div class="control-right">
      <?php if (is_admin()): ?>
        <a class="btn btn-primary" href="form_kegiatan.php">+ Tambah Kegiatan</a>
      <?php endif; ?>
      <a class="btn" href="?<?= e(http_build_query(array_merge($_GET, ['filter' => 1]))) ?>#filter">Filter</a>
    </div>
  </div>

  <!-- Panel filter -->
  <form class="filter-panel" id="filter" method="GET" action="kegiatan.php" <?= isset($_GET['filter']) ? '' : 'hidden' ?>>
    <label>
      Kategori
      <select name="kategori" class="input">
        <option value="">Semua</option>
        <?php foreach (['Seminar','Rapat','Lomba','Sosial','Latihan'] as $k): ?>
          <option <?= $fKat === $k ? 'selected' : '' ?>><?= e($k) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>
      Status
      <select name="status" class="input">
        <option value="">Semua</option>
        <?php foreach (['Direncanakan','Berlangsung','Selesai','Dibatalkan'] as $s): ?>
          <option <?= $fStatus === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <input type="hidden" name="q" value="<?= e($q) ?>" />
    <button type="submit" class="btn btn-primary">Terapkan</button>
    <a class="btn" href="kegiatan.php">Reset</a>
  </form>

  <!-- Tabel -->
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Nama Kegiatan</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Lokasi</th>
          <th>PIC</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr class="empty-row"><td colspan="8">Tidak ada kegiatan ditemukan.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['kategori']) ?></td>
            <td><?= e(format_tanggal($row['tanggal'])) ?></td>
            <td><?= e(format_jam($row['jam'])) ?></td>
            <td><?= e($row['lokasi']) ?></td>
            <td><?= e($row['pic']) ?></td>
            <td><?= e($row['status']) ?></td>
            <td>
              <?php if (is_admin()): ?>
              <div class="actions">
                <a class="btn btn-sm" href="form_kegiatan.php?edit=<?= (int)$row['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-danger" href="hapus_kegiatan.php?id=<?= (int)$row['id'] ?>"
                   onclick="return confirm('Hapus kegiatan &quot;<?= e($row['nama']) ?>&quot;?')">Hapus</a>
              </div>
              <?php else: ?>
                <span class="text-secondary">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
  <div class="pagination">
    <a class="page-btn" href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page - 1]))) ?>" <?= $page <= 1 ? 'disabled' : '' ?>>&lt;</a>
    <?php for ($p = 1; $p <= $pages; $p++): ?>
      <a class="page-btn <?= $p === $page ? 'active' : '' ?>"
         href="?<?= e(http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
    <?php endfor; ?>
    <a class="page-btn" href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page + 1]))) ?>" <?= $page >= $pages ? 'disabled' : '' ?>>&gt;</a>
  </div>
  <?php endif; ?>

<?php include 'footer.php'; ?>
