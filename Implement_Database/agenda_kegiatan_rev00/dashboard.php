<?php
session_start();
include 'koneksi.php';
$halaman = 'dashboard';
include 'header.php';
?>
      <h2 class="judul-halaman">Dashboard</h2>
      <h3 class="sub-judul">Agenda Terdekat</h3>

      <div class="tabel-wrap">
        <table class="table tabel">
          <thead>
            <tr>
              <th scope="col">Tanggal</th>
              <th scope="col">Jam</th>
              <th scope="col">Nama Kegiatan</th>
              <th scope="col">Lokasi</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // agenda terdekat: status Direncanakan / Berlangsung
            $query = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE status IN ('Direncanakan','Berlangsung') ORDER BY tanggal ASC, jam ASC LIMIT 5");

            if (mysqli_num_rows($query) == 0) {
            ?>
              <tr class="baris-kosong">
                <td colspan="5">Belum ada agenda.</td>
              </tr>
            <?php
            }

            while ($data = mysqli_fetch_assoc($query)) {
              $tgl = strtotime($data['tanggal']);
            ?>
              <tr>
                <td><?php echo date('j', $tgl) . ' ' . $bulan[date('n', $tgl)] . ' ' . date('Y', $tgl); ?></td>
                <td><?php echo date('H.i', strtotime($data['jam'])); ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['lokasi']; ?></td>
                <td><?php echo $data['status']; ?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>

<?php include 'footer.php'; ?>
