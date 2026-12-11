<?php
/* =========================================================
   pie.php: el final de cada página.
   ========================================================= */
?>
  </main>

  <footer class="border-top bg-2 mt-12">
    <div class="container py-8">
      <div class="row g-6">
        <div class="md:col-5">
          <p class="fw-bold fs-lg mb-2"><i class="bi bi-key-fill fg-primary" aria-hidden="true"></i> <?= e(SITIO_NOMBRE) ?></p>
          <p class="fg-2 mb-0">Te ayudamos a comprar, vender y alquilar sin sorpresas. Web de ejemplo del curso de Bootstrap 6: los inmuebles son inventados.</p>
        </div>
        <div class="col-6 md:col-3">
          <p class="fw-semibold mb-2">La web</p>
          <ul class="list-unstyled vstack gap-1 mb-0">
            <li><a href="<?= RAIZ ?>inmuebles.php?operacion=venta">Comprar</a></li>
            <li><a href="<?= RAIZ ?>inmuebles.php?operacion=alquiler">Alquilar</a></li>
            <li><a href="<?= RAIZ ?>contacto.php">Vender tu casa</a></li>
            <li><a href="<?= RAIZ ?>admin/login.php">Acceso al panel</a></li>
          </ul>
        </div>
        <div class="col-6 md:col-4">
          <p class="fw-semibold mb-2">Oficina</p>
          <address class="fg-2 mb-0">
            Plaza Mayor, 1 · Tu ciudad<br>
            Lunes a viernes, de 9:00 a 19:00<br>
            <a href="<?= RAIZ ?>contacto.php">Escríbenos</a>
          </address>
        </div>
      </div>
      <p class="fs-sm fg-3 border-top pt-4 mt-6 mb-0">© <?= date('Y') ?> <?= e(SITIO_NOMBRE) ?> · Hecho con Bootstrap 6, PHP y MySQL</p>
    </div>
  </footer>

  <script type="module" src="<?= e(rutaBootstrap('bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
  <script src="<?= RAIZ ?>assets/js/inmobiliaria.js" defer></script>
</body>
</html>
