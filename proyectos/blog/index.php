<?php
/**
 * Portada del blog: lista de entradas publicadas.
 *   index.php                    todas, de la más nueva a la más antigua
 *   index.php?categoria=php      solo las de una categoría
 *   index.php?q=formularios      búsqueda por texto
 *   ...&pagina=2                 página 2 del listado
 */
require __DIR__ . '/inc/app.php';

$porPagina = (int) $CONFIG['sitio']['por_pagina'];
$pagina    = max(1, (int) ($_GET['pagina'] ?? 1));
$busqueda  = trim((string) ($_GET['q'] ?? ''));
$slugCat   = trim((string) ($_GET['categoria'] ?? ''));

// 1. Montamos el WHERE poco a poco, con marcadores (:nombre) para los datos
$condiciones = ["p.estado = 'publicado'"];
$parametros  = [];
$categoria   = null;

if ($slugCat !== '') {
    $categoria = consulta('SELECT * FROM categorias WHERE slug = :slug', ['slug' => $slugCat])->fetch();
    if (!$categoria) {
        http_response_code(404);
        $tituloPagina = 'Categoría no encontrada';
        require __DIR__ . '/inc/cabecera.php';
        echo '<h1 class="fs-3xl fw-bold">Esa categoría no existe</h1><p><a href="' . e(url_inicio()) . '">Volver a la portada</a></p>';
        require __DIR__ . '/inc/pie.php';
        exit;
    }
    $condiciones[] = 'p.categoria_id = :cat';
    $parametros['cat'] = $categoria['id'];
}

if ($busqueda !== '') {
    $condiciones[] = '(p.titulo LIKE :q1 OR p.resumen LIKE :q2 OR p.contenido LIKE :q3)';
    $like = '%' . addcslashes($busqueda, '%_\\') . '%';
    $parametros += ['q1' => $like, 'q2' => $like, 'q3' => $like];
}

$where = implode(' AND ', $condiciones);

// 2. ¿Cuántas hay en total? (para la paginación)
$total = (int) consulta("SELECT COUNT(*) FROM posts p WHERE $where", $parametros)->fetchColumn();
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$pagina = min($pagina, $totalPaginas);
$desde  = ($pagina - 1) * $porPagina;

// 3. Las entradas de esta página. LIMIT/OFFSET son números enteros ya validados.
$posts = consulta(
    "SELECT p.titulo, p.slug, p.resumen, p.contenido, p.imagen, p.publicado_en,
            c.nombre AS categoria, c.slug AS categoria_slug, u.nombre AS autor,
            (SELECT COUNT(*) FROM comentarios co WHERE co.post_id = p.id AND co.aprobado = 1) AS num_comentarios
       FROM posts p
       LEFT JOIN categorias c ON c.id = p.categoria_id
       JOIN usuarios u ON u.id = p.autor_id
      WHERE $where
      ORDER BY p.publicado_en DESC, p.id DESC
      LIMIT $porPagina OFFSET $desde",
    $parametros
)->fetchAll();

// 4. Textos de la página según lo que se esté viendo
if ($categoria) {
    $tituloPagina = $categoria['nombre'];
    $descripcion  = $categoria['descripcion'];
    $seccion      = $categoria['slug'];
    $urlPagina    = fn(int $n) => url_categoria($categoria['slug'], $n);
} elseif ($busqueda !== '') {
    $tituloPagina = 'Buscar: ' . $busqueda;
    $urlPagina    = fn(int $n) => url_busqueda($busqueda, $n);
} else {
    $seccion   = 'inicio';
    $urlPagina = fn(int $n) => url_inicio($n);
}
if ($pagina > 1 && isset($tituloPagina)) {
    $tituloPagina .= " (página $pagina)";
}

// La primera entrada de la portada sale destacada, en grande
$destacado = (!$categoria && $busqueda === '' && $pagina === 1 && $posts) ? array_shift($posts) : null;

require __DIR__ . '/inc/cabecera.php';
?>

<div class="row g-8">
  <div class="lg:col-8 vstack gap-8">

    <?php if ($categoria): ?>
      <header>
        <span class="badge badge-subtle theme-primary mb-2">Categoría</span>
        <h1 class="fs-4xl fw-bold mb-2"><?= e($categoria['nombre']) ?></h1>
        <p class="fs-lg fg-2 mb-0"><?= e($categoria['descripcion']) ?></p>
      </header>
    <?php elseif ($busqueda !== ''): ?>
      <header>
        <h1 class="fs-4xl fw-bold mb-2">Resultados para «<?= e($busqueda) ?>»</h1>
        <p class="fg-2 mb-0"><?= $total === 1 ? '1 entrada encontrada' : $total . ' entradas encontradas' ?> · <a href="<?= e(url_inicio()) ?>">Ver todas</a></p>
      </header>
    <?php else: ?>
      <h1 class="visually-hidden"><?= e($CONFIG['sitio']['nombre']) ?>: últimas entradas</h1>
    <?php endif; ?>

    <?php if ($destacado): ?>
      <!-- ---------- Entrada destacada ---------- -->
      <article class="card overflow-hidden destacado">
        <div class="row g-0">
          <div class="md:col-6">
            <img src="<?= e($destacado['imagen']) ?>" width="800" height="500" class="w-100 h-100 object-fit-cover" alt="" loading="eager">
          </div>
          <div class="md:col-6">
            <div class="card-body p-6 h-100 d-flex flex-column">
              <span class="badge badge-subtle theme-primary align-self-start mb-3"><i class="bi bi-star-fill" aria-hidden="true"></i> Lo último</span>
              <h2 class="fs-3xl fw-bold lh-sm mb-3">
                <a class="stretched-link enlace-titulo" href="<?= e(url_post($destacado['slug'])) ?>"><?= e($destacado['titulo']) ?></a>
              </h2>
              <p class="fg-2"><?= e($destacado['resumen']) ?></p>
              <p class="fs-sm fg-3 mt-auto mb-0">
                <?= e($destacado['autor']) ?> · <time datetime="<?= e(substr($destacado['publicado_en'], 0, 10)) ?>"><?= fecha_es($destacado['publicado_en']) ?></time>
                · <?= minutos_lectura($destacado['contenido']) ?> min de lectura
              </p>
            </div>
          </div>
        </div>
      </article>
    <?php endif; ?>

    <?php if (!$posts && !$destacado): ?>
      <div class="alert theme-info align-items-center">
        <i class="bi bi-search" aria-hidden="true"></i>
        <p>No hay entradas que mostrar. <a class="alert-link" href="<?= e(url_inicio()) ?>">Vuelve a la portada</a>.</p>
      </div>
    <?php else: ?>
      <!-- ---------- Rejilla de entradas ---------- -->
      <div class="row row-cols-1 md:row-cols-2 g-6">
        <?php foreach ($posts as $post): ?>
          <div class="col">
            <article class="card h-100 overflow-hidden tarjeta-post">
              <img src="<?= e($post['imagen']) ?>" width="800" height="500" class="card-img-top h-auto object-fit-cover" alt="" loading="lazy">
              <div class="card-body d-flex flex-column">
                <?php if ($post['categoria']): ?>
                  <a class="badge badge-subtle theme-primary align-self-start mb-2 position-relative z-2" href="<?= e(url_categoria($post['categoria_slug'])) ?>"><?= e($post['categoria']) ?></a>
                <?php endif; ?>
                <h2 class="fs-xl fw-bold lh-sm mb-2">
                  <a class="stretched-link enlace-titulo" href="<?= e(url_post($post['slug'])) ?>"><?= e($post['titulo']) ?></a>
                </h2>
                <p class="fg-2 mb-4"><?= e($post['resumen']) ?></p>
                <p class="fs-sm fg-3 mt-auto mb-0 d-flex flex-wrap column-gap-3">
                  <span><i class="bi bi-calendar3" aria-hidden="true"></i> <time datetime="<?= e(substr($post['publicado_en'], 0, 10)) ?>"><?= fecha_es($post['publicado_en']) ?></time></span>
                  <span><i class="bi bi-chat" aria-hidden="true"></i> <?= (int) $post['num_comentarios'] ?><span class="visually-hidden"> comentarios</span></span>
                </p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <?= paginacion($pagina, $totalPaginas, $urlPagina, 'Páginas de entradas') ?>
    <?php endif; ?>
  </div>

  <?php require __DIR__ . '/inc/lateral.php'; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
