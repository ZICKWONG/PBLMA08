    </main>
  </div><!-- /.layout -->

  <!-- ==================== MODAL: PROFIL ==================== -->
  <div class="modal-overlay" id="modalProfil" hidden>
    <div class="modal modal--sm" role="dialog" aria-modal="true" aria-labelledby="modalProfilTitle">
      <h3 class="modal-title" id="modalProfilTitle">Profil</h3>
      <div class="profil-body">
        <div class="profil-avatar">
          <img src="logo.png" alt="Logo PBL-IF MA08" />
        </div>
        <p><strong><?= e($u['nama'] ?? '-') ?></strong></p>
        <p class="text-secondary"><?= is_admin() ? 'Admin — dapat mengelola data' : 'Anggota — hanya melihat (read-only)' ?></p>
        <p class="text-secondary"><?= e($u['email'] ?? '-') ?></p>
      </div>
      <div class="form-actions">
        <a class="btn btn-danger" href="logout.php">Keluar</a>
        <button type="button" class="btn" id="btnTutupProfil">Tutup</button>
      </div>
    </div>
  </div>

  <!-- ==================== TOAST / NOTIFIKASI ==================== -->
  <?php if ($flash = get_flash()): ?>
  <div class="toast <?= $flash['type'] === 'error' ? 'error' : '' ?>" id="toast" style="display:block;"><?= e($flash['msg']) ?></div>
  <?php else: ?>
  <div class="toast" id="toast" hidden></div>
  <?php endif; ?>

  <script>
    // Modal profil
    (function () {
      var btn = document.getElementById('btnProfil');
      var modal = document.getElementById('modalProfil');
      var close = document.getElementById('btnTutupProfil');
      if (btn) btn.addEventListener('click', function () { modal.hidden = false; });
      if (close) close.addEventListener('click', function () { modal.hidden = true; });
      if (modal) modal.addEventListener('click', function (e) {
        if (e.target === modal) modal.hidden = true;
      });
    })();

    // Toast otomatis hilang
    (function () {
      var t = document.getElementById('toast');
      if (t && !t.hidden) {
        setTimeout(function () { t.hidden = true; }, 2600);
      }
    })();
  </script>
</body>
</html>
