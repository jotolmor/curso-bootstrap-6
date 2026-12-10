<?php
// =============================================================
// PÁGINA 404: "no existe". La usan servicio.php y noticia.php
// cuando el slug no está en la base de datos.
// =============================================================
if (!defined('PORTAL_DIR')) {               // si alguien la abre directamente
    require __DIR__ . '/includes/arranque.php';
    http_response_code(404);
}

$titulo = 'Página no encontrada';
$migas = [];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-12 text-center">
      <div class="container">
        <p class="fs-5xl mb-2" aria-hidden="true">🔭</p>
        <h1 class="fs-4xl fw-bold mb-3">No encontramos esa página</h1>
        <p class="fs-lg fg-2 mb-6">Puede que el enlace esté mal escrito o que la hayamos retirado.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a class="btn-solid theme-primary" href="<?= e(url('index.php')) ?>">Ir al inicio</a>
          <a class="btn-outline theme-secondary" href="<?= e(url('noticias.php')) ?>">Ver noticias</a>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
