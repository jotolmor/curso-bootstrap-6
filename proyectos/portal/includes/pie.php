<?php
// =============================================================
// PIE COMÚN: se incluye al final de cada página.
// =============================================================
?>
  </main>

  <!-- ==================== PIE (inicio) ==================== -->
  <footer class="pie-sitio pt-10 pb-6 mt-12" data-bs-theme="dark">
    <div class="container">
      <div class="row g-8">
        <div class="md:col-5">
          <p class="fw-bold fs-xl mb-2"><i class="bi bi-broadcast-pin" aria-hidden="true"></i> <?= e($config['nombre_sitio']) ?></p>
          <p class="fg-2 mb-0">Consultoría digital para pymes. Webs claras, tiendas que venden y formación sin jerga.</p>
        </div>
        <nav class="col-6 md:col-3" aria-label="Portal">
          <h2 class="fs-md fw-bold mb-3">Portal</h2>
          <ul class="list-unstyled vstack gap-2 mb-0">
            <li><a class="enlace-pie" href="<?= e(url('quienes-somos.php')) ?>">Quiénes somos</a></li>
            <li><a class="enlace-pie" href="<?= e(url('servicios.php')) ?>">Servicios</a></li>
            <li><a class="enlace-pie" href="<?= e(url('noticias.php')) ?>">Noticias</a></li>
            <li><a class="enlace-pie" href="<?= e(url('contacto.php')) ?>">Contacto</a></li>
          </ul>
        </nav>
        <div class="col-6 md:col-4">
          <h2 class="fs-md fw-bold mb-3">Contacto</h2>
          <address class="vstack gap-2 mb-0 fg-2">
            <span><i class="bi bi-geo-alt" aria-hidden="true"></i> Calle Mayor, 21 · Villaejemplo</span>
            <span><i class="bi bi-telephone" aria-hidden="true"></i> <a class="enlace-pie" href="tel:900000000">900 000 000</a></span>
            <span><i class="bi bi-envelope" aria-hidden="true"></i> <a class="enlace-pie" href="mailto:hola@example.com">hola@example.com</a></span>
          </address>
        </div>
      </div>
      <hr class="my-6">
      <p class="fs-sm fg-3 mb-0">© <?= date('Y') ?> <?= e($config['nombre_sitio']) ?>. Empresa ficticia: proyecto de ejemplo del curso de Bootstrap 6.</p>
    </div>
  </footer>
  <!-- ==================== PIE (fin) ==================== -->

  <script type="module" src="<?= e(bootstrap('bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
  <script defer src="<?= e(recurso('assets/js/portal.js')) ?>"></script>
</body>
</html>
