<?php
// =============================================================
// UNA NOTICIA: noticia.php?slug=abrimos-oficina-en-el-centro
// =============================================================
require __DIR__ . '/includes/arranque.php';

$slug = (string) ($_GET['slug'] ?? '');
$noticia = consultar_uno(
    'SELECT n.*, c.nombre AS categoria, c.slug AS categoria_slug
       FROM noticias n
       JOIN categorias c ON c.id = n.categoria_id
      WHERE n.slug = ?',
    [$slug]
);

if ($noticia === null) {
    http_response_code(404);
    require __DIR__ . '/no-encontrado.php';
    exit;
}

// Otras noticias de la misma categoría.
$relacionadas = consultar(
    'SELECT n.slug, n.titulo, n.publicada_en
       FROM noticias n
      WHERE n.categoria_id = ? AND n.id <> ?
      ORDER BY n.publicada_en DESC
      LIMIT 3',
    [$noticia['categoria_id'], $noticia['id']]
);

$titulo = $noticia['titulo'];
$descripcion = $noticia['resumen'];
$migas = [['Noticias', 'noticias.php'], [$noticia['titulo']]];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10">
      <div class="container">
        <div class="row g-8">
          <article class="lg:col-8" aria-labelledby="titulo-pagina">
            <p class="d-flex flex-wrap gap-2 align-items-center fg-3 mb-3">
              <a class="badge badge-subtle theme-primary" href="<?= e(url('noticias.php', ['categoria' => $noticia['categoria_slug']])) ?>"><?= e($noticia['categoria']) ?></a>
              <time datetime="<?= e(date('Y-m-d', strtotime($noticia['publicada_en']))) ?>"><?= e(fecha_larga($noticia['publicada_en'])) ?></time>
              · <?= e($noticia['autor']) ?>
            </p>
            <h1 class="fs-4xl fw-bold mb-4" id="titulo-pagina"><?= e($noticia['titulo']) ?></h1>
            <p class="fs-lg fg-2 mb-6"><?= e($noticia['resumen']) ?></p>
            <img class="img-fluid rounded-7 mb-6" src="https://picsum.photos/seed/<?= e($noticia['imagen']) ?>/960/540" width="960" height="540" alt="">
            <div class="texto-largo">
              <?= parrafos($noticia['contenido']) ?>
            </div>
          </article>

          <aside class="lg:col-4">
            <div class="card">
              <div class="card-body">
                <h2 class="fs-lg fw-bold mb-3">Más de «<?= e($noticia['categoria']) ?>»</h2>
<?php if ($relacionadas): ?>
                <ul class="list-unstyled vstack gap-3 mb-0">
<?php foreach ($relacionadas as $otra): ?>
                  <li>
                    <a class="fw-semibold" href="<?= e(url('noticia.php', ['slug' => $otra['slug']])) ?>"><?= e($otra['titulo']) ?></a>
                    <br><small class="fg-3"><?= e(fecha_larga($otra['publicada_en'])) ?></small>
                  </li>
<?php endforeach; ?>
                </ul>
<?php else: ?>
                <p class="fg-2 mb-0">No hay más noticias en esta categoría.</p>
<?php endif; ?>
              </div>
            </div>
            <a class="btn-outline theme-secondary w-100 mt-5" href="<?= e(url('noticias.php')) ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a noticias</a>
          </aside>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
