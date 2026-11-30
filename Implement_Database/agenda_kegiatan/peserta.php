<?php
// peserta.php — Peserta Kegiatan (pilih kegiatan, tambah, kehadiran, hapus)
include 'koneksi.php';
include 'functions.php';
require_login();

$kid = (int)($_GET['kegiatan'] ?? 0);

// Daftar kegiatan untuk dropdown
$kegiatanList = mysqli_query($koneksi, "SELECT id, nama FROM kegiatan ORDER BY tanggal ASC, jam ASC");

// Kegiatan terpilih (default: yang pertama)
if ($kid <= 0) {
    mysqli_data_seek($kegiatanList, 0);
    $first = mysqli_fetch_assoc($kegiatanList);
    $kid = $first ? (int)$first['id'] : 0;
    mysqli_data_seek($kegiatanList, 0);
}

// Data peserta + info anggota
$pesertaList = [];
if ($kid > 0) {
    $res = mysqli_query(
        $koneksi,
        "SELECT p.id AS peserta_id, p.kehadiran, a.id AS anggota_id, a.nim, a.nama, a.jabatan
         FROM peserta p
         JOIN anggota a ON a.id = p.anggota_id
         WHERE p.kegiatan_id = $kid
         ORDER BY p.id ASC"
    );
    while ($r = mysqli_fetch_assoc($res)) $pesertaList[] = $r;
}

// Anggota yang belum jadi peserta (untuk dropdown tambah)
$belumPeserta = [];
if ($kid > 0) {
    $res = mysqli_query(
        $koneksi,
        "SELECT a.id, a.nama, a.nim FROM anggota a
         WHERE a.id NOT IN (SELECT anggota_id FROM peserta WHERE kegiatan_id = $kid)
         ORDER BY a.nama ASC"
    );
    while ($r = mysqli_fetch_assoc($res)) $belumPeserta[] = $r;
}

$active = 'peserta';
include 'header.php';
?>

  <h2 class="page-heading">Peserta Kegiatan</h2>

  <!-- Pilih kegiatan -->
  <div class="form-row form-row--inline">
    <label class="form-label" for="pesertaKegiatan">Kegiatan:</label>
    <div class="form-field">
      <select id="pesertaKegiatan" class="input input--wide"
              onchange="location='peserta.php?kegiatan='+this.value">
        <?php mysqli_data_seek($kegiatanList, 0); while ($k = mysqli_fetch_assoc($kegiatanList)): ?>
          <option value="<?= (int)$k['id'] ?>" <?= $kid === (int)$k['id'] ? 'selected' : '' ?>>
            <?= e($k['nama']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </div>

  <!-- Tambah peserta (admin only) -->
  <?php if (is_admin()): ?>
  <form class="form-row form-row--inline" id="rowTambahPeserta" method="POST" action="tambah_peserta.php">
    <input type="hidden" name="kegiatan_id" value="<?= $kid ?>" />
    <label class="form-label" for="pesertaAnggota">Tambah peserta:</label>
    <div class="form-field form-field--inline">
      <select id="pesertaAnggota" name="anggota_id" class="input input--wide" required>
        <option value="">Pilih anggota</option>
        <?php foreach ($belumPeserta as $a): ?>
          <option value="<?= (int)$a['id'] ?>"><?= e($a['nama']) ?> — <?= e($a['nim']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary">+ Tambah Peserta</button>
    </div>
  </form>
  <?php endif; ?>

  <!-- Tabel peserta -->
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th class="col-narrow">No</th>
          <th>NIM</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>Kehadiran</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pesertaList)): ?>
          <tr class="empty-row"><td colspan="6">Belum ada peserta untuk kegiatan ini.</td></tr>
        <?php else: $no = 1; foreach ($pesertaList as $p): ?>
          <tr>
            <td class="col-narrow"><?= $no++ ?></td>
            <td><?= e($p['nim']) ?></td>
            <td><?= e($p['nama']) ?></td>
            <td><?= e($p['jabatan']) ?></td>
            <td>
              <?php if (is_admin()): ?>
                <!-- Admin: dropdown kehadiran langsung tersimpan -->
                <select class="input" data-kehadiran
                        onchange="simpanKehadiran(<?= (int)$p['peserta_id'] ?>, this.value)">
                  <?php foreach (['Hadir','Belum','Tidak Hadir'] as $h): ?>
                    <option <?= $p['kehadiran'] === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <!-- Anggota: read-only -->
                <span><?= e($p['kehadiran']) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (is_admin()): ?>
                <div class="actions">
                  <a class="btn btn-sm btn-danger" href="hapus_peserta.php?id=<?= (int)$p['peserta_id'] ?>&kegiatan=<?= $kid ?>"
                     onclick="return confirm('Hapus peserta &quot;<?= e($p['nama']) ?>&quot;?')">Hapus</a>
                </div>
              <?php else: ?>
                <span class="text-secondary">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (is_admin()): ?>
  <div class="form-actions">
    <button type="button" class="btn btn-primary" id="btnSimpanKehadiran" onclick="simpanSemuaKehadiran()">Simpan Kehadiran</button>
  </div>
  <?php endif; ?>

  <script>
    // Simpan 1 kehadiran (via dropdown)
    function simpanKehadiran(pesertaId, nilai) {
      var f = document.createElement('form');
      f.method = 'POST';
      f.action = 'simpan_kehadiran.php';
      f.innerHTML =
        '<input type="hidden" name="peserta_id" value="' + pesertaId + '">' +
        '<input type="hidden" name="kehadiran" value="' + nilai + '">' +
        '<input type="hidden" name="kegiatan" value="<?= $kid ?>">';
      document.body.appendChild(f);
      f.submit();
    }

    // Tombol "Simpan Kehadiran": kirim semua dropdown sekaligus
    function simpanSemuaKehadiran() {
      var selects = document.querySelectorAll('select[data-kehadiran]');
      var f = document.createElement('form');
      f.method = 'POST';
      f.action = 'simpan_kehadiran.php';
      f.innerHTML = '<input type="hidden" name="kegiatan" value="<?= $kid ?>">';
      selects.forEach(function (s, i) {
        var row = s.closest('tr');
        var link = row ? row.querySelector('a[href*="hapus_peserta"]') : null;
        // ambil peserta_id dari URL hapus (format ...?id=XX)
        var pid = '';
        if (link) {
          var m = link.getAttribute('href').match(/id=(\d+)/);
          if (m) pid = m[1];
        }
        if (pid) {
          f.innerHTML += '<input type="hidden" name="ids[]" value="' + pid + '">';
          f.innerHTML += '<input type="hidden" name="vals[]" value="' + s.value + '">';
        }
      });
      document.body.appendChild(f);
      f.submit();
    }
  </script>

<?php include 'footer.php'; ?>
