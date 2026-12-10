  </main>

  <footer class="bg-1 border-top mt-12">
    <div class="container py-8">
      <div class="row g-6">
        <div class="md:col-5">
          <p class="fw-bold fs-lg mb-2"><i class="bi bi-flower2 fg-success" aria-hidden="true"></i> <?= e(TIENDA_NOMBRE) ?></p>
          <p class="fg-2 mb-0">Plantas cultivadas sin prisas y enviadas con maceta. Envío gratis desde <?= euros(ENVIO_GRATIS_DESDE_CENT) ?>.</p>
        </div>
        <div class="md:col-4">
          <p class="fw-semibold mb-2">Ayuda</p>
          <ul class="list-unstyled fg-2 vstack gap-1 mb-0">
            <li><i class="bi bi-truck" aria-hidden="true"></i> Envío en 2-4 días laborables</li>
            <li><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Si llega dañada, te mandamos otra</li>
            <li><i class="bi bi-shield-check" aria-hidden="true"></i> Pago seguro (aquí, simulado)</li>
          </ul>
        </div>
        <div class="md:col-3">
          <p class="fw-semibold mb-2">El proyecto</p>
          <p class="fs-sm fg-3 mb-0">Tienda de ejemplo del <strong>Curso Bootstrap 6</strong>: Bootstrap 6, PHP y MySQL. No vende nada de verdad.</p>
        </div>
      </div>
    </div>
  </footer>

  <script type="module" src="<?= e(($raiz ?? '') . RUTA_ASSETS_CURSO) ?>bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
