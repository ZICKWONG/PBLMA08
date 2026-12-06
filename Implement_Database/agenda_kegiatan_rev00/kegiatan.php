<?php
session_start();
include 'koneksi.php';
$halaman = 'kegiatan';
include 'header.php';

// ambil kata kunci, filter, dan halaman dari URL
$q        = isset($_GET['q']) ? $_GET['q'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$status   = isset($_GET['status']) ? $_GET['status'] : '';
$page     = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$batas    = 4; // jumlah data per halaman

// susun kondisi WHERE
$where = "WHERE 1=1";
if ($q != '') {
    $cari = mysqli_real_escape_string($koneksi, $q);
    $where .= " AND (nama LIKE '%$cari%' OR lokasi LIKE '%$cari%' OR pic LIKE '%$cari%')";
}
if ($kategori != '') {
    $kat = mysqli_real_escape_string($koneksi, $kategori);
    $where .= " AND kategori='$kat'";
}
if ($status != '') {
    $sts = mysqli_real_escape_string($koneksi, $status);
    $where .= " AND status='$sts'";
}

// hitung total data untuk pagination
$hitung = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM kegiatan $where");
$total  = mysqli_fetch_assoc($hitung)['jumlah'];
$jumlah_halaman = ceil($total / $batas);
if ($jumlah_halaman < 1) {
    $jumlah_halaman = 1;
}
if ($page < 1) {
    $page = 1;
}
if ($page > $jumlah_halaman) {
    $page = $jumlah_halaman;
}
$mulai = ($page - 1) * $batas;

// parameter filter untuk link pagination
$link = "q=" . urlencode($q) . "&kategori=" . urlencode($kategori) . "&status=" . urlencode($status);

$daftar_kategori = array('Seminar', 'Rapat', 'Lomba', 'Sosial', 'Latihan');
$daftar_status   = array('Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan');
?>
      <h2 class="judul-halaman">Data Kegiatan</h2>

      <!-- Baris kontrol -->
      <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" action="kegiatan.php" method="GET">
          <input type="text" class="form-control" style="width:327px;" name="q" placeholder="Cari kegiatan (nama, lokasi, PIC)" value="<?php echo htmlspecialchars($q); ?>">
          <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori); ?>">
          <input type="hidden" name="status" value="<?php echo htmlspecialchars($status); ?>">
          <button type="submit" class="btn btn-light">Cari</button>
        </form>
        <div class="d-flex gap-2">
          <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="form_kegiatan.php" class="btn btn-dark">+ Tambah Kegiatan</a>
          <?php } ?>
          <button type="button" class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#panelFilter">Filter</button>
        </div>
      </div>

      <!-- Panel filter -->
      <div class="collapse <?php if ($kategori != '' || $status != '') echo 'show'; ?>" id="panelFilter">
        <form class="panel-filter" action="kegiatan.php" method="GET">
          <input type="hidden" name="q" value="<?php echo htmlspecialchars($q); ?>">
          <label>
            Kategori
            <select name="kategori" class="form-select" onchange="this.form.submit()">
              <option value="">Semua</option>
              <?php foreach ($daftar_kategori as $k) { ?>
                <option value="<?php echo $k; ?>" <?php if ($kategori == $k) echo 'selected'; ?>><?php echo $k; ?></option>
              <?php } ?>
            </select>
          </label>
          <label>
            Status
            <select name="status" class="form-select" onchange="this.form.submit()">
              <option value="">Semua</option>
              <?php foreach ($daftar_status as $s) { ?>
                <option value="<?php echo $s; ?>" <?php if ($status == $s) echo 'selected'; ?>><?php echo $s; ?></option>
              <?php } ?>
            </select>
          </label>
          <a href="kegiatan.php" class="btn btn-light">Reset</a>
        </form>
      </div>

      <!-- Tabel -->
      <div class="tabel-wrap">
        <table class="table tabel">
          <thead>
            <tr>
              <th scope="col">Nama Kegiatan</th>
              <th scope="col">Kategori</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Jam</th>
              <th scope="col">Lokasi</th>
              <th scope="col">PIC</th>
              <th scope="col">Status</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM kegiatan $where ORDER BY tanggal ASC, jam ASC LIMIT $mulai, $batas");

            if (mysqli_num_rows($query) == 0) {
            ?>
              <tr class="baris-kosong">
                <td colspan="8">Tidak ada kegiatan ditemukan.</td>
              </tr>
            <?php
            }

            while ($data = mysqli_fetch_assoc($query)) {
              $tgl = strtotime($data['tanggal']);
            ?>
              <tr>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['kategori']; ?></td>
                <td><?php echo date('j', $tgl) . ' ' . $bulan[date('n', $tgl)] . ' ' . date('Y', $tgl); ?></td>
                <td><?php echo date('H.i', strtotime($data['jam'])); ?></td>
                <td><?php echo $data['lokasi']; ?></td>
                <td><?php echo $data['pic']; ?></td>
                <td><?php echo $data['status']; ?></td>
                <td class="text-center">
                  <?php if ($_SESSION['role'] == 'admin') { ?>
                    <a href="form_kegiatan.php?edit=<?php echo $data['id']; ?>" class="btn btn-light btn-sm me-1">Edit</a>
                    <a href="hapus_kegiatan.php?id=<?php echo $data['id']; ?>" class="btn btn-light btn-sm"
                       onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">Hapus</a>
                  <?php } else { ?>
                    <span class="text-secondary">—</span>
                  <?php } ?>
                </td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($jumlah_halaman > 1) { ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
              <a class="page-link" href="?<?php echo $link; ?>&page=<?php echo $page - 1; ?>">&lt;</a>
            </li>
            <?php for ($i = 1; $i <= $jumlah_halaman; $i++) { ?>
              <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                <a class="page-link" href="?<?php echo $link; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
              </li>
            <?php } ?>
            <li class="page-item <?php if ($page >= $jumlah_halaman) echo 'disabled'; ?>">
              <a class="page-link" href="?<?php echo $link; ?>&page=<?php echo $page + 1; ?>">&gt;</a>
            </li>
          </ul>
        </nav>
      <?php } ?>

<?php include 'footer.php'; ?>
