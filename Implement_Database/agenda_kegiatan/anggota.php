<?php
// anggota.php — Data Anggota (cari, filter, modal tambah/ubah → tabel `anggota`)
include 'koneksi.php';
include 'functions.php';
require_login();

$q         = trim($_GET['q'] ?? '');
$fJabatan  = $_GET['jabatan'] ?? '';

$where = "1=1";
if ($q !== '') {
    $qs = mysqli_real_escape_string($koneksi, $q);
    $where .= " AND (nim LIKE '%$qs%' OR nama LIKE '%$qs%')";
}
if ($fJabatan !== '') {
    $fj = mysqli_real_escape_string($koneksi, $fJabatan);
    $where .= " AND jabatan='$fj'";
}

$data = mysqli_query($koneksi, "SELECT * FROM anggota WHERE $where ORDER BY id ASC");

$active = 'anggota';
include 'header.php';
?>

  <h2 class="page-heading">Data Anggota</h2>

  <!-- Baris kontrol -->
  <div class="control-row">
    <div class="control-left">
      <form method="GET" action="anggota.php" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input
          type="text"
          name="q"
          class="input"
          style="width:320px;max-width:100%;"
          placeholder="Cari anggota (NIM, nama)"
          value="<?= e($q) ?>"
        />
        <?php if ($fJabatan): ?><input type="hidden" name="jabatan" value="<?= e($fJabatan) ?>" /><?php endif; ?>
        <button type="submit" class="btn">Cari</button>
      </form>
    </div>
    <div class="control-right">
      <?php if (is_admin()): ?>
        <button type="button" class="btn btn-primary" id="btnTambahAnggota">+ Tambah Anggota</button>
      <?php endif; ?>
      <a class="btn" href="?<?= e(http_build_query(array_merge($_GET, ['filter' => 1]))) ?>#filter">Filter</a>
    </div>
  </div>

  <!-- Panel filter -->
  <form class="filter-panel" id="filter" method="GET" action="anggota.php" <?= isset($_GET['filter']) ? '' : 'hidden' ?>>
    <label>
      Jabatan
      <select name="jabatan" class="input">
        <option value="">Semua</option>
        <?php foreach (['Ketua','Sekretaris','Bendahara','Anggota'] as $j): ?>
          <option <?= $fJabatan === $j ? 'selected' : '' ?>><?= e($j) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <input type="hidden" name="q" value="<?= e($q) ?>" />
    <button type="submit" class="btn btn-primary">Terapkan</button>
    <a class="btn" href="anggota.php">Reset</a>
  </form>

  <!-- Tabel -->
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th class="col-narrow">No</th>
          <th>NIM</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($data) === 0): ?>
          <tr class="empty-row"><td colspan="5">Tidak ada anggota ditemukan.</td></tr>
        <?php else: $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
          <tr>
            <td class="col-narrow"><?= $no++ ?></td>
            <td><?= e($row['nim']) ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= e($row['jabatan']) ?></td>
            <td>
              <?php if (is_admin()): ?>
              <div class="actions">
                <button type="button" class="btn btn-sm edit-button"
                        data-id="<?= (int)$row['id'] ?>"
                        data-nim="<?= e($row['nim']) ?>"
                        data-nama="<?= e($row['nama']) ?>"
                        data-jabatan="<?= e($row['jabatan']) ?>">Edit</button>
                <a class="btn btn-sm btn-danger" href="hapus_anggota.php?id=<?= (int)$row['id'] ?>"
                   onclick="return confirm('Hapus anggota &quot;<?= e($row['nama']) ?>&quot;?')">Hapus</a>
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

  <!-- ==================== MODAL: FORM ANGGOTA ==================== -->
  <?php if (is_admin()): ?>
  <div class="modal-overlay" id="modalAnggota" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalAnggotaTitle">
      <h3 class="modal-title" id="modalAnggotaTitle">Form Anggota (Tambah / Ubah)</h3>

      <!-- Tambah -->
      <form class="form" id="formTambahAnggota" method="POST" action="tambah_anggota.php" novalidate hidden>
        <div class="form-row">
          <label class="form-label" for="aNim">NIM <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="aNim" name="nim" class="input" placeholder="Masukkan NIM" required />
            <p class="field-error" id="errNim" hidden>! NIM wajib diisi</p>
          </div>
        </div>
        <div class="form-row">
          <label class="form-label" for="aNama">Nama <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="aNama" name="nama" class="input" placeholder="Masukkan nama" required />
            <p class="field-error" id="errANama" hidden>! Nama wajib diisi</p>
          </div>
        </div>
        <div class="form-row">
          <label class="form-label" for="aJabatan">Jabatan <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="aJabatan" name="jabatan" class="input" placeholder="Masukkan jabatan" required />
            <p class="field-error" id="errAJabatan" hidden>! Jabatan wajib diisi</p>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-batal">Batal</button>
        </div>
      </form>

      <!-- Ubah -->
      <form class="form" id="formUbahAnggota" method="POST" action="ubah_anggota.php" novalidate hidden>
        <input type="hidden" name="id" id="uId" />
        <div class="form-row">
          <label class="form-label" for="uNim">NIM <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="uNim" name="nim" class="input" required />
          </div>
        </div>
        <div class="form-row">
          <label class="form-label" for="uNama">Nama <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="uNama" name="nama" class="input" required />
          </div>
        </div>
        <div class="form-row">
          <label class="form-label" for="uJabatan">Jabatan <span class="req">*</span></label>
          <div class="form-field">
            <input type="text" id="uJabatan" name="jabatan" class="input" required />
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-batal">Batal</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function () {
      var modal = document.getElementById('modalAnggota');
      var fTambah = document.getElementById('formTambahAnggota');
      var fUbah = document.getElementById('formUbahAnggota');

      function openModal(mode) {
        modal.hidden = false;
        fTambah.hidden = mode !== 'tambah';
        fUbah.hidden = mode !== 'ubah';
        document.getElementById('modalAnggotaTitle').textContent =
          mode === 'tambah' ? 'Form Anggota (Tambah / Ubah)' : 'Form Anggota (Tambah / Ubah)';
      }
      function closeModal() { modal.hidden = true; }

      var btnTambah = document.getElementById('btnTambahAnggota');
      if (btnTambah) btnTambah.addEventListener('click', function () {
        fTambah.reset();
        openModal('tambah');
      });

      document.querySelectorAll('.edit-button').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.getElementById('uId').value = btn.dataset.id;
          document.getElementById('uNim').value = btn.dataset.nim;
          document.getElementById('uNama').value = btn.dataset.nama;
          document.getElementById('uJabatan').value = btn.dataset.jabatan;
          openModal('ubah');
        });
      });

      document.querySelectorAll('.btn-batal').forEach(function (b) {
        b.addEventListener('click', closeModal);
      });
      modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    })();
  </script>
  <?php endif; ?>

<?php include 'footer.php'; ?>
