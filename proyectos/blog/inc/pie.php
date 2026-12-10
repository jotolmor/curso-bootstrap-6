<?php
/** Pie común de la parte pública. Cierra lo que abrió cabecera.php. */
?>
  </main>

  <!-- ==================== PIE ==================== -->
  <footer class="border-top bg-1 py-8 mt-8">
    <div class="container d-flex flex-wrap gap-4 align-items-center justify-content-between">
      <p class="mb-0 fg-2">
        <strong><?= e($CONFIG['sitio']['nombre']) ?></strong> · Proyecto de ejemplo del curso de Bootstrap 6
        <span class="d-block fs-sm fg-3">Hecho con Bootstrap 6, PHP y MySQL</span>
      </p>
      <?php if (!MODO_DEMO): ?>
        <a class="btn-outline theme-secondary btn-sm" href="admin/"><i class="bi bi-lock" aria-hidden="true"></i> Panel de administración</a>
      <?php endif; ?>
    </div>
  </footer>

  <script type="module" src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="assets/js/blog.js"></script>
</body>
</html>
