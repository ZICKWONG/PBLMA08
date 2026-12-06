<?php
session_start();
include 'koneksi.php';
$halaman = 'laporan';
include 'header.php';

// ambil filter dari URL
$mulai    = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$akhir    = isset($_GET['akhir']) ? $_GET['akhir'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$status   = isset($_GET['status']) ? $_GET['status'] : '';

// susun kondisi WHERE
$where = "WHERE 1=1";
if ($mulai != '') {
    $m = mysqli_real_escape_string($koneksi, $mulai);
    $where .= " AND kegiatan.tanggal >= '$m'";
}
if ($akhir != '') {
    $a = mysqli_real_escape_string($koneksi, $akhir);
    $where .= " AND kegiatan.tanggal <= '$a'";
}
if ($kategori != '') {
    $kat = mysqli_real_escape_string($koneksi, $kategori);
    $where .= " AND kegiatan.kategori='$kat'";
}
if ($status != '') {
    $sts = mysqli_real_escape_string($koneksi, $status);
    $where .= " AND kegiatan.status='$sts'";
}

$daftar_kategori = array('Seminar', 'Rapat', 'Lomba', 'Sosial', 'Latihan');
$daftar_status   = array('Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan');
?>
      <h2 class="judul-halaman">Laporan Kegiatan</h2>

      <!-- Filter -->
      <form action="laporan.php" method="GET" class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <span class="fw-bold me-1">Periode:</span>
        <input type="date" class="form-control" style="width:163px;" name="mulai" value="<?php echo htmlspecialchars($mulai); ?>">
        <span class="fw-bold mx-1">s.d.</span>
        <input type="date" class="form-control" style="width:163px;" name="akhir" value="<?php echo htmlspecialchars($akhir); ?>">

        <span class="fw-bold ms-2 me-1">Kategori:</span>
        <select name="kategori" class="form-select" style="width:100px;">
          <option value="">Semua</option>
          <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?php echo $k; ?>" <?php if ($kategori == $k) echo 'selected'; ?>><?php echo $k; ?></option>
          <?php } ?>
        </select>

        <span class="fw-bold ms-2 me-1">Status:</span>
        <select name="status" class="form-select" style="width:135px;">
          <option value="">Semua</option>
          <?php foreach ($daftar_status as $s) { ?>
            <option value="<?php echo $s; ?>" <?php if ($status == $s) echo 'selected'; ?>><?php echo $s; ?></option>
          <?php } ?>
        </select>

        <button type="submit" class="btn btn-dark ms-2" style="padding:10px 18px;">Tampilkan</button>
      </form>

      <h3 class="sub-judul">Tabel Rekap</h3>

      <div class="tabel-wrap">
        <table class="table tabel">
          <thead>
            <tr>
              <th scope="col" class="text-center" style="width:58px;">No</th>
              <th scope="col">Nama Kegiatan</th>
              <th scope="col">Kategori</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Status</th>
              <th scope="col">Jumlah Peserta</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // jumlah peserta dihitung otomatis dari tabel peserta
            $query = mysqli_query($koneksi, "SELECT kegiatan.*, COUNT(peserta.id) AS jumlah_peserta
                                             FROM kegiatan
                                             LEFT JOIN peserta ON peserta.kegiatan_id = kegiatan.id
                                             $where
                                             GROUP BY kegiatan.id
                                             ORDER BY kegiatan.tanggal ASC, kegiatan.jam ASC");
            $no = 1;
            $total_kegiatan = 0;
            $total_peserta  = 0;

            if (mysqli_num_rows($query) == 0) {
            ?>
              <tr class="baris-kosong">
                <td colspan="6">Tidak ada data untuk filter ini.</td>
              </tr>
            <?php
            }

            while ($data = mysqli_fetch_assoc($query)) {
              $tgl = strtotime($data['tanggal']);
              $total_kegiatan++;
              $total_peserta += $data['jumlah_peserta'];
            ?>
              <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['kategori']; ?></td>
                <td><?php echo date('j', $tgl) . ' ' . $bulan[date('n', $tgl)] . ' ' . date('Y', $tgl); ?></td>
                <td><?php echo $data['status']; ?></td>
                <td><?php echo $data['jumlah_peserta']; ?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
          <?php if ($total_kegiatan > 0) { ?>
            <tfoot>
              <tr>
                <td colspan="5">Total kegiatan: <?php echo $total_kegiatan; ?></td>
                <td><?php echo $total_peserta; ?></td>
              </tr>
            </tfoot>
          <?php } ?>
        </table>
      </div>

      <p class="text-secondary fst-italic mt-3" style="font-size:14px;">Angka rekap dihitung dari data aplikasi, bukan diketik manual.</p>

<?php include 'footer.php'; ?>
