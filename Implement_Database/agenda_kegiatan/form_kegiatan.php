<?php
// form_kegiatan.php — Form Tambah / Ubah Kegiatan (hanya admin)
include 'koneksi.php';
include 'functions.php';
require_admin();

$editId = (int)($_GET['edit'] ?? 0);
$row = null;
if ($editId > 0) {
    $res = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id=$editId LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    if (!$row) {
        set_flash('Data kegiatan tidak ditemukan.', 'error');
        header('Location: kegiatan.php');
        exit;
    }
}

// Opsi PIC dari tabel anggota
$anggotaList = mysqli_query($koneksi, "SELECT nama FROM anggota ORDER BY nama ASC");

$active = 'kegiatan';
include 'header.php';
?>

  <h2 class="page-heading">Form Kegiatan (Tambah / Ubah)</h2>

  <form class="form" method="POST" action="<?= $row ? 'ubah_kegiatan.php' : 'tambah_kegiatan.php' ?>" novalidate>
    <?php if ($row): ?>
      <input type="hidden" name="id" value="<?= (int)$row['id'] ?>" />
    <?php endif; ?>

    <div class="form-row">
      <label class="form-label" for="fNama">Nama kegiatan <span class="req">*</span></label>
      <div class="form-field">
        <input type="text" id="fNama" name="nama" class="input" placeholder="Masukkan nama kegiatan"
               value="<?= e($row['nama'] ?? '') ?>" required />
        <p class="field-error" id="errNama" hidden>! Nama kegiatan wajib diisi</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fKategori">Kategori <span class="req">*</span></label>
      <div class="form-field">
        <select id="fKategori" name="kategori" class="input" required>
          <option value="">Pilih kategori</option>
          <?php foreach (['Seminar','Rapat','Lomba','Sosial','Latihan'] as $k): ?>
            <option <?= ($row['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
        <p class="field-error" id="errKategori" hidden>! Kategori wajib dipilih</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fTanggal">Tanggal <span class="req">*</span></label>
      <div class="form-field form-field--narrow">
        <input type="date" id="fTanggal" name="tanggal" class="input"
               value="<?= e($row['tanggal'] ?? '') ?>" required />
        <p class="field-error" id="errTanggal" hidden>! Tanggal wajib diisi</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fJam">Jam <span class="req">*</span></label>
      <div class="form-field form-field--narrow">
        <input type="time" id="fJam" name="jam" class="input"
               value="<?= e($row ? substr($row['jam'], 0, 5) : '') ?>" required />
        <p class="field-error" id="errJam" hidden>! Jam wajib diisi</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fLokasi">Lokasi <span class="req">*</span></label>
      <div class="form-field">
        <input type="text" id="fLokasi" name="lokasi" class="input" placeholder="Masukkan lokasi"
               value="<?= e($row['lokasi'] ?? '') ?>" required />
        <p class="field-error" id="errLokasi" hidden>! Lokasi wajib diisi</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fPic">PIC <span class="req">*</span></label>
      <div class="form-field">
        <select id="fPic" name="pic" class="input" required>
          <option value="">Pilih anggota</option>
          <?php while ($a = mysqli_fetch_assoc($anggotaList)): ?>
            <option value="<?= e($a['nama']) ?>" <?= ($row['pic'] ?? '') === $a['nama'] ? 'selected' : '' ?>>
              <?= e($a['nama']) ?>
            </option>
          <?php endwhile; ?>
        </select>
        <p class="field-error" id="errPic" hidden>! PIC wajib dipilih</p>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fStatus">Status <span class="req">*</span></label>
      <div class="form-field">
        <select id="fStatus" name="status" class="input" required>
          <?php foreach (['Direncanakan','Berlangsung','Selesai','Dibatalkan'] as $s): ?>
            <option <?= ($row['status'] ?? 'Direncanakan') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <label class="form-label" for="fDeskripsi">Deskripsi</label>
      <div class="form-field">
        <textarea id="fDeskripsi" name="deskripsi" class="input" rows="4" placeholder="Deskripsi singkat kegiatan"><?= e($row['deskripsi'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a class="btn" href="kegiatan.php">Batal</a>
    </div>
  </form>

<?php include 'footer.php'; ?>
