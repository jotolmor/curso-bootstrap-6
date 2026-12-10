<?php
/** Panel: resumen y lista de entradas (con filtro por estado y paginación). */
require __DIR__ . '/../inc/app.php';
exigir_login();

$porPagina = 10;
$pagina    = max(1, (int) ($_GET['pagina'] ?? 1));
$estado    = (string) ($_GET['estado'] ?? '');
if (!in_array($estado, ['publicado', 'borrador'], true)) {
    $estado = '';
}

// Cifras para las tarjetas de arriba
$cifras = consulta(
    "SELECT
        (SELECT COUNT(*) FROM posts WHERE estado = 'publicado') AS publicadas,
        (SELECT COUNT(*) FROM posts WHERE estado = 'borrador')  AS borradores,
        (SELECT COUNT(*) FROM comentarios WHERE aprobado = 1)    AS comentarios,
        (SELECT COUNT(*) FROM comentarios WHERE aprobado = 0)    AS pendientes"
)->fetch();

$where = $estado ? 'WHERE p.estado = :estado' : '';
$parametros = $estado ? ['estado' => $estado] : [];

$total = (int) consulta("SELECT COUNT(*) FROM posts p $where", $parametros)->fetchColumn();
$totalPaginas = max(1, (int) ceil($total / $porPagina));
$pagina = min($pagina, $totalPaginas);
$desde = ($pagina - 1) * $porPagina;

$posts = consulta(
    "SELECT p.id, p.titulo, p.slug, p.estado, p.publicado_en, p.actualizado, c.nombre AS categoria,
            (SELECT COUNT(*) FROM comentarios co WHERE co.post_id = p.id) AS num_comentarios
       FROM posts p
       LEFT JOIN categorias c ON c.id = p.categoria_id
       $where
      ORDER BY p.estado = 'borrador' DESC, p.publicado_en DESC, p.id DESC
      LIMIT $porPagina OFFSET $desde",
    $parametros
)->fetchAll();

$tituloPagina = 'Entradas';
$activo = 'entradas';
require __DIR__ . '/inc/cabecera.php';

$tarjetas = [
    ['Publicadas', $cifras['publicadas'], 'file-earmark-check', 'success'],
    ['Borradores', $cifras['borradores'], 'file-earmark', 'secondary'],
    ['Comentarios', $cifras['comentarios'], 'chat-left-text', 'info'],
    ['Por moderar', $cifras['pendientes'], 'hourglass-split', 'warning'],
];
$filtros = ['' => 'Todas', 'publicado' => 'Publicadas', 'borrador' => 'Borradores'];
?>

<div class="d-flex flex-wrap align-items-center gap-3">
  <div class="me-auto">
    <h1 class="fs-3xl fw-bold mb-1">Entradas</h1>
    <p class="fg-2 mb-0">Escribe, edita y publica las entradas del blog.</p>
  </div>
  <a class="btn-solid theme-primary" href="editar.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva entrada</a>
</div>

<!-- ---------- Cifras ---------- -->
<section aria-label="Resumen">
  <div class="row row-cols-2 xl:row-cols-4 g-4">
    <?php foreach ($tarjetas as [$texto, $numero, $icono, $color]): ?>
      <div class="col">
        <div class="card h-100">
          <div class="card-body flex-row align-items-center gap-3">
            <span class="avatar avatar-subtle theme-<?= $color ?> flex-shrink-0" aria-hidden="true"><i class="bi bi-<?= $icono ?>"></i></span>
            <div>
              <p class="fs-3xl fw-bold lh-1 mb-1"><?= (int) $numero ?></p>
              <p class="fs-sm fg-2 mb-0"><?= $texto ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ---------- Tabla de entradas ---------- -->
<section class="card" aria-labelledby="tablaTitulo">
  <div class="card-header flex-row flex-wrap align-items-center gap-3">
    <h2 class="fs-lg fw-bold mb-0 me-auto" id="tablaTitulo">Todas las entradas</h2>
    <nav class="nav nav-pills" aria-label="Filtrar por estado">
      <?php foreach ($filtros as $valor => $texto): ?>
        <a class="nav-link<?= $estado === $valor ? ' active' : '' ?>" href="index.php<?= $valor ? '?estado=' . $valor : '' ?>"<?= $estado === $valor ? ' aria-current="page"' : '' ?>><?= $texto ?></a>
      <?php endforeach; ?>
    </nav>
  </div>

  <?php if (!$posts): ?>
    <div class="card-body"><p class="fg-2 mb-0">No hay entradas aquí todavía.</p></div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <caption class="visually-hidden">Entradas del blog</caption>
        <thead>
          <tr>
            <th scope="col">Título</th>
            <th scope="col" class="d-none md:d-table-cell">Categoría</th>
            <th scope="col">Estado</th>
            <th scope="col" class="d-none md:d-table-cell">Fecha</th>
            <th scope="col" class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $p): ?>
            <tr>
              <td class="min-w-0">
                <a class="fw-semibold enlace-titulo" href="editar.php?id=<?= (int) $p['id'] ?>"><?= e($p['titulo']) ?></a>
                <div class="fs-sm fg-3"><i class="bi bi-chat" aria-hidden="true"></i> <?= (int) $p['num_comentarios'] === 1 ? '1 comentario' : (int) $p['num_comentarios'] . ' comentarios' ?></div>
              </td>
              <td class="d-none md:d-table-cell"><?= $p['categoria'] ? e($p['categoria']) : '<span class="fg-3">Sin categoría</span>' ?></td>
              <td>
                <?php if ($p['estado'] === 'publicado'): ?>
                  <span class="badge badge-subtle theme-success">Publicada</span>
                <?php else: ?>
                  <span class="badge badge-subtle theme-secondary">Borrador</span>
                <?php endif; ?>
              </td>
              <td class="d-none md:d-table-cell text-nowrap fs-sm"><?= $p['publicado_en'] ? fecha_es($p['publicado_en']) : '<span class="fg-3">—</span>' ?></td>
              <td class="text-end text-nowrap">
                <?php if ($p['estado'] === 'publicado'): ?>
                  <a class="btn-icon btn-text theme-secondary btn-sm" href="../<?= e(url_post($p['slug'])) ?>" data-bs-toggle="tooltip" data-bs-title="Ver en el blog" aria-label="Ver «<?= e($p['titulo']) ?>» en el blog"><i class="bi bi-eye" aria-hidden="true"></i></a>
                <?php endif; ?>
                <a class="btn-icon btn-text theme-primary btn-sm" href="editar.php?id=<?= (int) $p['id'] ?>" data-bs-toggle="tooltip" data-bs-title="Editar" aria-label="Editar «<?= e($p['titulo']) ?>»"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                <form method="post" action="borrar.php" class="d-inline">
                  <?= csrf_campo() ?>
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                  <button type="submit" class="btn-icon btn-text theme-danger btn-sm"
                          data-confirmar="Vas a borrar «<?= e($p['titulo']) ?>» y sus <?= (int) $p['num_comentarios'] ?> comentarios. No se puede deshacer."
                          data-bs-toggle="tooltip" data-bs-title="Borrar" aria-label="Borrar «<?= e($p['titulo']) ?>»"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($totalPaginas > 1): ?>
      <div class="card-body border-top">
        <?= paginacion($pagina, $totalPaginas, fn(int $n) => 'index.php?' . http_build_query(array_filter(['estado' => $estado, 'pagina' => $n > 1 ? $n : null])), 'Páginas de entradas') ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/inc/pie.php'; ?>
