<?php
session_start();
include 'koneksi.php';

// hanya admin yang boleh membuka form ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

// nilai awal form (kosong = mode tambah)
$data = array(
    'id'        => '',
    'nama'      => '',
    'kategori'  => '',
    'tanggal'   => '',
    'jam'       => '',
    'lokasi'    => '',
    'pic'       => '',
    'status'    => 'Direncanakan',
    'deskripsi' => ''
);

// kalau ada ?edit=id berarti mode ubah
$id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
if ($id > 0) {
    $query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
    $data  = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>
            alert('Data kegiatan tidak ditemukan');
            window.location.href = 'kegiatan.php';
        </script>";
        exit;
    }
}

$halaman = 'kegiatan';
include 'header.php';

$daftar_kategori = array('Seminar', 'Rapat', 'Lomba', 'Sosial', 'Latihan');
$daftar_status   = array('Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan');
?>
      <h2 class="judul-halaman">Form Kegiatan (Tambah / Ubah)</h2>

      <form action="<?php echo ($id > 0) ? 'ubah_kegiatan.php' : 'tambah_kegiatan.php'; ?>" method="POST" style="max-width:777px;">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <div class="row mb-3">
          <label for="nama" class="col-sm-4 col-form-label fw-bold">Nama kegiatan <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama kegiatan" value="<?php echo $data['nama']; ?>" required>
          </div>
        </div>

        <div class="row mb-3">
          <label for="kategori" class="col-sm-4 col-form-label fw-bold">Kategori <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <select class="form-select" id="kategori" name="kategori" required>
              <option value="">Pilih kategori</option>
              <?php foreach ($daftar_kategori as $k) { ?>
                <option value="<?php echo $k; ?>" <?php if ($data['kategori'] == $k) echo 'selected'; ?>><?php echo $k; ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <label for="tanggal" class="col-sm-4 col-form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <input type="date" class="form-control" style="max-width:225px;" id="tanggal" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>
          </div>
        </div>

        <div class="row mb-3">
          <label for="jam" class="col-sm-4 col-form-label fw-bold">Jam <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <input type="time" class="form-control" style="max-width:225px;" id="jam" name="jam" value="<?php echo substr($data['jam'], 0, 5); ?>" required>
          </div>
        </div>

        <div class="row mb-3">
          <label for="lokasi" class="col-sm-4 col-form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Masukkan lokasi" value="<?php echo $data['lokasi']; ?>" required>
          </div>
        </div>

        <div class="row mb-3">
          <label for="pic" class="col-sm-4 col-form-label fw-bold">PIC <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <select class="form-select" id="pic" name="pic" required>
              <option value="">Pilih anggota</option>
              <?php
              // pilihan PIC diambil dari tabel anggota
              $anggota = mysqli_query($koneksi, "SELECT nama FROM anggota ORDER BY nama ASC");
              while ($a = mysqli_fetch_assoc($anggota)) {
              ?>
                <option value="<?php echo $a['nama']; ?>" <?php if ($data['pic'] == $a['nama']) echo 'selected'; ?>><?php echo $a['nama']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <label for="status" class="col-sm-4 col-form-label fw-bold">Status <span class="text-danger">*</span></label>
          <div class="col-sm-8">
            <select class="form-select" id="status" name="status" required>
              <?php foreach ($daftar_status as $s) { ?>
                <option value="<?php echo $s; ?>" <?php if ($data['status'] == $s) echo 'selected'; ?>><?php echo $s; ?></option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <label for="deskripsi" class="col-sm-4 col-form-label fw-bold">Deskripsi</label>
          <div class="col-sm-8">
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi singkat kegiatan"><?php echo $data['deskripsi']; ?></textarea>
          </div>
        </div>

        <button type="submit" class="btn btn-dark me-2">Simpan</button>
        <a href="kegiatan.php" class="btn btn-light">Batal</a>
      </form>

<?php include 'footer.php'; ?>
