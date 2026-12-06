    </div>
    <!-- /Konten Utama -->
  </div>

  <!-- Modal Profil -->
  <div class="modal fade" id="modalProfil" tabindex="-1" aria-labelledby="modalProfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content p-3">
        <h5 class="modal-title fw-bold mb-3" id="modalProfilLabel">Profil</h5>
        <div class="text-center">
          <div class="profil-avatar">
            <img src="logo.png" alt="Logo PBL-IF MA08">
          </div>
          <p class="mb-1"><strong><?php echo $_SESSION['nama']; ?></strong></p>
          <p class="text-secondary mb-1">
            <?php
            if ($_SESSION['role'] == 'admin') {
                echo 'Admin — dapat mengelola data';
            } else {
                echo 'Anggota — hanya melihat (read-only)';
            }
            ?>
          </p>
          <p class="text-secondary"><?php echo $_SESSION['email']; ?></p>
        </div>
        <div class="d-flex gap-2">
          <a href="logout.php" class="btn btn-danger">Keluar</a>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
