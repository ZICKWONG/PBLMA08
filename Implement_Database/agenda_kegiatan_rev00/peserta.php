<?php
session_start();
include 'koneksi.php';
$halaman = 'peserta';
include 'header.php';

// kegiatan yang dipilih (dari URL), kalau kosong pakai kegiatan pertama
$kegiatan_id = isset($_GET['kegiatan']) ? (int)$_GET['kegiatan'] : 0;
if ($kegiatan_id == 0) {
    $pertama = mysqli_query($koneksi, "SELECT id FROM kegiatan ORDER BY tanggal ASC, jam ASC LIMIT 1");
    $data_pertama = mysqli_fetch_assoc($pertama);
    if ($data_pertama) {
        $kegiatan_id = $data_pertama['id'];
    }
}

$daftar_kehadiran = array('Belum', 'Hadir', 'Tidak Hadir');
?>
      <h2 class="judul-halaman">Peserta Kegiatan</h2>

      <!-- Pilih kegiatan -->
      <form action="peserta.php" method="GET" class="row g-2 align-items-center mb-3">
        <label for="kegiatan" class="col-auto fw-bold" style="width:145px;">Kegiatan:</label>
        <div class="col-auto">
          <select class="form-select" style="width:266px;" id="kegiatan" name="kegiatan" onchange="this.form.submit()">
            <?php
            $kegiatan = mysqli_query($koneksi, "SELECT id, nama FROM kegiatan ORDER BY tanggal ASC, jam ASC");
            while ($k = mysqli_fetch_assoc($kegiatan)) {
            ?>
              <option value="<?php echo $k['id']; ?>" <?php if ($kegiatan_id == $k['id']) echo 'selected'; ?>><?php echo $k['nama']; ?></option>
            <?php
            }
            ?>
          </select>
        </div>
      </form>

      <?php if ($_SESSION['role'] == 'admin') { ?>
      <!-- Tambah peserta -->
      <form action="tambah_peserta.php" method="POST" class="row g-2 align-items-center mb-3">
        <input type="hidden" name="kegiatan_id" value="<?php echo $kegiatan_id; ?>">
        <label for="anggota_id" class="col-auto fw-bold" style="width:145px;">Tambah peserta:</label>
        <div class="col-auto">
          <select class="form-select" style="width:266px;" id="anggota_id" name="anggota_id" required>
            <option value="">Pilih anggota</option>
            <?php
            // hanya anggota yang belum terdaftar di kegiatan ini
            $anggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id NOT IN (SELECT anggota_id FROM peserta WHERE kegiatan_id='$kegiatan_id') ORDER BY nama ASC");
            while ($a = mysqli_fetch_assoc($anggota)) {
            ?>
              <option value="<?php echo $a['id']; ?>"><?php echo $a['nama']; ?></option>
            <?php
            }
            ?>
          </select>
        </div>
        <div class="col-auto ms-1">
          <button type="submit" class="btn btn-dark">+ Tambah Peserta</button>
        </div>
      </form>
      <?php } ?>

      <!-- Tabel peserta + simpan kehadiran -->
      <form action="simpan_kehadiran.php" method="POST">
        <input type="hidden" name="kegiatan_id" value="<?php echo $kegiatan_id; ?>">

        <div class="tabel-wrap">
          <table class="table tabel">
            <thead>
              <tr>
                <th scope="col" class="text-center" style="width:58px;">No</th>
                <th scope="col">NIM</th>
                <th scope="col">Nama</th>
                <th scope="col">Jabatan</th>
                <th scope="col">Kehadiran</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = mysqli_query($koneksi, "SELECT peserta.id, peserta.kehadiran, anggota.nim, anggota.nama, anggota.jabatan
                                               FROM peserta
                                               JOIN anggota ON anggota.id = peserta.anggota_id
                                               WHERE peserta.kegiatan_id='$kegiatan_id'
                                               ORDER BY anggota.nama ASC");
              $no = 1;

              if (mysqli_num_rows($query) == 0) {
              ?>
                <tr class="baris-kosong">
                  <td colspan="6">Belum ada peserta untuk kegiatan ini.</td>
                </tr>
              <?php
              }

              while ($data = mysqli_fetch_assoc($query)) {
              ?>
                <tr>
                  <td class="text-center"><?php echo $no++; ?></td>
                  <td><?php echo $data['nim']; ?></td>
                  <td><?php echo $data['nama']; ?></td>
                  <td><?php echo $data['jabatan']; ?></td>
                  <td>
                    <?php if ($_SESSION['role'] == 'admin') { ?>
                      <select class="form-select form-select-sm" style="width:160px;" name="kehadiran[<?php echo $data['id']; ?>]">
                        <?php foreach ($daftar_kehadiran as $h) { ?>
                          <option value="<?php echo $h; ?>" <?php if ($data['kehadiran'] == $h) echo 'selected'; ?>><?php echo $h; ?></option>
                        <?php } ?>
                      </select>
                    <?php } else { ?>
                      <?php echo $data['kehadiran']; ?>
                    <?php } ?>
                  </td>
                  <td>
                    <?php if ($_SESSION['role'] == 'admin') { ?>
                      <a href="hapus_peserta.php?id=<?php echo $data['id']; ?>&kegiatan=<?php echo $kegiatan_id; ?>" class="btn btn-light btn-sm"
                         onclick="return confirm('Yakin ingin menghapus peserta ini?')">Hapus</a>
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

        <?php if ($_SESSION['role'] == 'admin') { ?>
          <button type="submit" class="btn btn-dark mt-4">Simpan Kehadiran</button>
        <?php } ?>
      </form>

<?php include 'footer.php'; ?>
