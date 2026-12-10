<?php
/** Moderación de comentarios: aprobar, ocultar o borrar. */
require __DIR__ . '/../inc/app.php';
exigir_login();

// Acciones (llegan por POST desde los botones de cada comentario)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $id = (int) ($_POST['id'] ?? 0);
    $accion = (string) ($_POST['accion'] ?? '');

    match ($accion) {
        'aprobar' => consulta('UPDATE comentarios SET aprobado = 1 WHERE id = :id', ['id' => $id]),
        'ocultar' => consulta('UPDATE comentarios SET aprobado = 0 WHERE id = :id', ['id' => $id]),
        'borrar'  => consulta('DELETE FROM comentarios WHERE id = :id', ['id' => $id]),
        default   => null,
    };
    $mensajes = ['aprobar' => 'Comentario publicado.', 'ocultar' => 'Comentario ocultado: vuelve a estar pendiente.', 'borrar' => 'Comentario borrado.'];
    if (isset($mensajes[$accion])) {
        flash('success', $mensajes[$accion]);
    }
    redirigir('comentarios.php?ver=' . urlencode((string) ($_POST['ver'] ?? 'pendientes')));
}

$ver = ($_GET['ver'] ?? 'pendientes') === 'aprobados' ? 'aprobados' : 'pendientes';
$comentarios = consulta(
    'SELECT co.id, co.nombre, co.email, co.contenido, co.creado, co.aprobado, p.titulo, p.slug, p.estado
       FROM comentarios co
       JOIN posts p ON p.id = co.post_id
      WHERE co.aprobado = :aprobado
      ORDER BY co.creado DESC
      LIMIT 100',
    ['aprobado' => $ver === 'aprobados' ? 1 : 0]
)->fetchAll();

$tituloPagina = 'Comentarios';
$activo = 'comentarios';
require __DIR__ . '/inc/cabecera.php';
?>

<div>
  <h1 class="fs-3xl fw-bold mb-1">Comentarios</h1>
  <p class="fg-2 mb-0">Los comentarios nuevos esperan aquí hasta que los apruebes.</p>
</div>

<section class="card" aria-labelledby="listaTitulo">
  <div class="card-header flex-row flex-wrap align-items-center gap-3">
    <h2 class="fs-lg fw-bold mb-0 me-auto" id="listaTitulo"><?= $ver === 'aprobados' ? 'Publicados' : 'Pendientes de moderar' ?></h2>
    <nav class="nav nav-pills" aria-label="Filtrar comentarios">
      <a class="nav-link<?= $ver === 'pendientes' ? ' active' : '' ?>" href="comentarios.php?ver=pendientes"<?= $ver === 'pendientes' ? ' aria-current="page"' : '' ?>>Pendientes <span class="badge theme-warning rounded-pill"><?= $pendientes ?></span></a>
      <a class="nav-link<?= $ver === 'aprobados' ? ' active' : '' ?>" href="comentarios.php?ver=aprobados"<?= $ver === 'aprobados' ? ' aria-current="page"' : '' ?>>Publicados</a>
    </nav>
  </div>

  <?php if (!$comentarios): ?>
    <div class="card-body">
      <p class="fg-2 mb-0"><i class="bi bi-check2-circle" aria-hidden="true"></i> <?= $ver === 'pendientes' ? '¡Todo al día! No hay comentarios por moderar.' : 'Todavía no hay comentarios publicados.' ?></p>
    </div>
  <?php else: ?>
    <ul class="list-group list-group-flush">
      <?php foreach ($comentarios as $c): ?>
        <li class="list-group-item d-flex flex-wrap md:flex-nowrap gap-3 align-items-start py-4">
          <span class="avatar avatar-subtle theme-<?= $c['aprobado'] ? 'success' : 'warning' ?> flex-shrink-0" aria-hidden="true"><?= e(iniciales($c['nombre'])) ?></span>
          <div class="flex-grow-1 min-w-0">
            <p class="mb-1">
              <strong><?= e($c['nombre']) ?></strong>
              <span class="fs-sm fg-3">&lt;<?= e($c['email']) ?>&gt; · <?= fecha_es($c['creado']) ?></span>
            </p>
            <p class="mb-2 texto-comentario"><?= nl2br(e($c['contenido'])) ?></p>
            <p class="fs-sm fg-3 mb-0">
              En:
              <?php if ($c['estado'] === 'publicado'): ?>
                <a href="../<?= e(url_post($c['slug'])) ?>#comentarios"><?= e($c['titulo']) ?></a>
              <?php else: ?>
                <?= e($c['titulo']) ?> <span class="badge badge-subtle theme-secondary">Borrador</span>
              <?php endif; ?>
            </p>
          </div>
          <div class="d-flex gap-2 flex-shrink-0">
            <form method="post">
              <?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <input type="hidden" name="ver" value="<?= $ver ?>">
              <?php if ($c['aprobado']): ?>
                <button type="submit" name="accion" value="ocultar" class="btn-outline theme-secondary btn-sm"><i class="bi bi-eye-slash" aria-hidden="true"></i> Ocultar</button>
              <?php else: ?>
                <button type="submit" name="accion" value="aprobar" class="btn-solid theme-success btn-sm"><i class="bi bi-check-lg" aria-hidden="true"></i> Aprobar</button>
              <?php endif; ?>
            </form>
            <form method="post">
              <?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <input type="hidden" name="ver" value="<?= $ver ?>">
              <input type="hidden" name="accion" value="borrar">
              <button type="submit" class="btn-icon btn-outline theme-danger btn-sm" data-confirmar="Vas a borrar el comentario de <?= e($c['nombre']) ?>. No se puede deshacer." aria-label="Borrar el comentario de <?= e($c['nombre']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/inc/pie.php'; ?>
