<?php
/**
 * Barra lateral: buscador, categorías y entradas recientes.
 * Usa $menuCategorias, que ya cargó cabecera.php.
 */
$recientes = consulta(
    "SELECT titulo, slug, publicado_en FROM posts
      WHERE estado = 'publicado'
      ORDER BY publicado_en DESC, id DESC
      LIMIT 4"
)->fetchAll();
?>
<aside class="lg:col-4 vstack gap-6" aria-label="Barra lateral">

  <!-- Buscador (GET: la búsqueda queda en la dirección y se puede compartir) -->
  <section class="card">
    <div class="card-body">
      <h2 class="fs-lg fw-bold mb-3" id="buscarTitulo">Buscar</h2>
      <form action="index.php" method="get" role="search" aria-labelledby="buscarTitulo">
        <div class="d-flex gap-2">
          <label class="visually-hidden" for="q">Texto a buscar</label>
          <input class="form-control" type="search" id="q" name="q" value="<?= e($busqueda ?? '') ?>" placeholder="Ej.: formularios" maxlength="80"<?= MODO_DEMO ? ' disabled' : '' ?>>
          <button class="btn-solid theme-primary btn-icon flex-shrink-0" type="submit" aria-label="Buscar"<?= MODO_DEMO ? ' disabled' : '' ?>><i class="bi bi-search" aria-hidden="true"></i></button>
        </div>
        <?php if (MODO_DEMO): ?><small class="form-text">El buscador necesita PHP: pruébalo al instalarlo.</small><?php endif; ?>
      </form>
    </div>
  </section>

  <!-- Categorías con su número de entradas -->
  <section class="card">
    <div class="card-header"><h2 class="fs-lg fw-bold mb-0">Categorías</h2></div>
    <div class="list-group list-group-flush">
      <?php foreach ($menuCategorias as $cat): ?>
        <a class="list-group-item list-group-item-action d-flex align-items-center<?= ($seccion ?? '') === $cat['slug'] ? ' active' : '' ?>" href="<?= e(url_categoria($cat['slug'])) ?>"<?= ($seccion ?? '') === $cat['slug'] ? ' aria-current="page"' : '' ?>>
          <?= e($cat['nombre']) ?>
          <span class="badge badge-subtle theme-secondary rounded-pill ms-auto"><?= (int) $cat['total'] ?><span class="visually-hidden"> entradas</span></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Entradas recientes -->
  <section class="card">
    <div class="card-header"><h2 class="fs-lg fw-bold mb-0">Recientes</h2></div>
    <ul class="list-group list-group-flush">
      <?php foreach ($recientes as $r): ?>
        <li class="list-group-item">
          <a class="enlace-titulo fw-semibold" href="<?= e(url_post($r['slug'])) ?>"><?= e($r['titulo']) ?></a>
          <div class="fs-sm fg-3"><?= fecha_es($r['publicado_en']) ?></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <!-- Sobre el blog -->
  <section class="card bg-1">
    <div class="card-body">
      <h2 class="fs-lg fw-bold">Sobre este blog</h2>
      <p class="fg-2 mb-0">Es el proyecto de ejemplo del curso: un blog completo con Bootstrap 6 por delante y PHP + MySQL por detrás. Úsalo como base para el tuyo.</p>
    </div>
  </section>
</aside>
