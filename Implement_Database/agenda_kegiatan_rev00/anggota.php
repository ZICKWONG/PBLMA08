<?php
session_start();
include 'koneksi.php';
$halaman = 'anggota';
include 'header.php';

// ambil kata kunci & filter dari URL
$q       = isset($_GET['q']) ? $_GET['q'] : '';
$jabatan = isset($_GET['jabatan']) ? $_GET['jabatan'] : '';

// susun kondisi WHERE
$where = "WHERE 1=1";
if ($q != '') {
    $cari = mysqli_real_escape_string($koneksi, $q);
    $where .= " AND (nim LIKE '%$cari%' OR nama LIKE '%$cari%')";
}
if ($jabatan != '') {
    $jab = mysqli_real_escape_string($koneksi, $jabatan);
    $where .= " AND jabatan='$jab'";
}

$daftar_jabatan = array('Ketua', 'Sekretaris', 'Bendahara', 'Anggota');
?>
      <h2 class="judul-halaman">Data Anggota</h2>

      <!-- Baris kontrol -->
      <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" action="anggota.php" method="GET">
          <input type="text" class="form-control" style="width:327px;" name="q" placeholder="Cari anggota (NIM, nama)" value="<?php echo htmlspecialchars($q); ?>">
          <input type="hidden" name="jabatan" value="<?php echo htmlspecialchars($jabatan); ?>">
          <button type="submit" class="btn btn-light">Cari</button>
        </form>
        <div class="d-flex gap-2">
          <?php if ($_SESSION['role'] == 'admin') { ?>
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#tambahDataModal">+ Tambah Anggota</button>
          <?php } ?>
          <button type="button" class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#panelFilter">Filter</button>
        </div>
      </div>

      <!-- Panel filter -->
      <div class="collapse <?php if ($jabatan != '') echo 'show'; ?>" id="panelFilter">
        <form class="panel-filter" action="anggota.php" method="GET">
          <input type="hidden" name="q" value="<?php echo htmlspecialchars($q); ?>">
          <label>
            Jabatan
            <select name="jabatan" class="form-select" onchange="this.form.submit()">
              <option value="">Semua</option>
              <?php foreach ($daftar_jabatan as $j) { ?>
                <option value="<?php echo $j; ?>" <?php if ($jabatan == $j) echo 'selected'; ?>><?php echo $j; ?></option>
              <?php } ?>
            </select>
          </label>
          <a href="anggota.php" class="btn btn-light">Reset</a>
        </form>
      </div>

      <?php if ($_SESSION['role'] == 'admin') { ?>
      <!-- Modal Tambah Data -->
      <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:572px;">
          <div class="modal-content p-3">
            <div class="modal-body">
              <h5 class="modal-title fw-bold mb-4" id="tambahDataLabel">Form Anggota (Tambah / Ubah)</h5>
              <form action="tambah_anggota.php" method="POST">
                <div class="row mb-3">
                  <label for="nim" class="col-sm-4 col-form-label fw-bold">NIM <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="nama" class="col-sm-4 col-form-label fw-bold">Nama <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama" required>
                  </div>
                </div>
                <div class="row mb-4">
                  <label for="jabatan" class="col-sm-4 col-form-label fw-bold">Jabatan <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Masukkan jabatan" required>
                  </div>
                </div>
                <button type="submit" class="btn btn-dark me-2">Simpan</button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Edit Data -->
      <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:572px;">
          <div class="modal-content p-3">
            <div class="modal-body">
              <h5 class="modal-title fw-bold mb-4" id="editDataLabel">Form Anggota (Tambah / Ubah)</h5>
              <form action="ubah_anggota.php" method="POST">
                <input type="hidden" id="edit-id" name="id">
                <div class="row mb-3">
                  <label for="edit-nim" class="col-sm-4 col-form-label fw-bold">NIM <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="edit-nim" name="nim" required>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="edit-nama" class="col-sm-4 col-form-label fw-bold">Nama <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="edit-nama" name="nama" required>
                  </div>
                </div>
                <div class="row mb-4">
                  <label for="edit-jabatan" class="col-sm-4 col-form-label fw-bold">Jabatan <span class="text-danger">*</span></label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" id="edit-jabatan" name="jabatan" required>
                  </div>
                </div>
                <button type="submit" class="btn btn-dark me-2">Simpan</button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>

      <!-- Tabel -->
      <div class="tabel-wrap">
        <table class="table tabel">
          <thead>
            <tr>
              <th scope="col" class="text-center" style="width:58px;">No</th>
              <th scope="col">NIM</th>
              <th scope="col">Nama</th>
              <th scope="col">Jabatan</th>
              <th scope="col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM anggota $where ORDER BY id ASC");
            $no = 1;

            if (mysqli_num_rows($query) == 0) {
            ?>
              <tr class="baris-kosong">
                <td colspan="5">Tidak ada anggota ditemukan.</td>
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
                <td class="text-center">
                  <?php if ($_SESSION['role'] == 'admin') { ?>
                    <button class="btn btn-light btn-sm me-1 edit-button"
                            data-bs-toggle="modal"
                            data-bs-target="#editDataModal"
                            data-id="<?php echo $data['id']; ?>"
                            data-nim="<?php echo $data['nim']; ?>"
                            data-nama="<?php echo $data['nama']; ?>"
                            data-jabatan="<?php echo $data['jabatan']; ?>">Edit</button>
                    <a href="hapus_anggota.php?id=<?php echo $data['id']; ?>" class="btn btn-light btn-sm"
                       onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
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

      <script>
        // isi form edit sesuai data pada baris yang diklik
        document.addEventListener('DOMContentLoaded', function () {
          const editButtons = document.querySelectorAll('.edit-button');
          editButtons.forEach(button => {
            button.addEventListener('click', function () {
              document.getElementById('edit-id').value = this.getAttribute('data-id');
              document.getElementById('edit-nim').value = this.getAttribute('data-nim');
              document.getElementById('edit-nama').value = this.getAttribute('data-nama');
              document.getElementById('edit-jabatan').value = this.getAttribute('data-jabatan');
            });
          });
        });
      </script>

<?php include 'footer.php'; ?>
