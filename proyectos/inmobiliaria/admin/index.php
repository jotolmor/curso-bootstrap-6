<?php
/* =========================================================
   admin/index.php: la lista de inmuebles del panel.
   ========================================================= */

require __DIR__ . '/../includes/arranque.php';
exigirLogin();

$inmuebles = db()->query(
    'SELECT i.id, i.referencia, i.titulo, i.operacion, i.tipo, i.precio, i.publicado, i.destacado,
            z.nombre AS zona,
            (SELECT f.ruta FROM fotos f WHERE f.inmueble_id = i.id ORDER BY f.orden, f.id LIMIT 1) AS foto,
            (SELECT COUNT(*) FROM mensajes m WHERE m.inmueble_id = i.id) AS mensajes
     FROM inmuebles i JOIN zonas z ON z.id = i.zona_id
     ORDER BY i.creado DESC, i.id DESC'
)->fetchAll();

$publicados = count(array_filter($inmuebles, fn($i) => $i['publicado']));

$titulo = 'Inmuebles · Panel · ' . SITIO_NOMBRE;
$activa = 'panel';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="container py-8 vstack gap-6">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <h1 class="fs-3xl fw-bold mb-0">Inmuebles</h1>
    <a class="btn-solid theme-primary" href="inmueble.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nuevo inmueble</a>
  </div>

  <?php pintarFlash(); ?>

  <div class="row row-cols-1 sm:row-cols-3 g-4">
    <div class="col"><div class="card"><div class="card-body"><p class="fg-2 mb-1">Total</p><p class="fs-3xl fw-bold mb-0"><?= count($inmuebles) ?></p></div></div></div>
    <div class="col"><div class="card"><div class="card-body"><p class="fg-2 mb-1">Publicados</p><p class="fs-3xl fw-bold mb-0"><?= $publicados ?></p></div></div></div>
    <div class="col"><div class="card"><div class="card-body"><p class="fg-2 mb-1">Mensajes sin leer</p><p class="fs-3xl fw-bold mb-0"><a href="mensajes.php"><?= mensajesSinLeer() ?></a></p></div></div></div>
  </div>

  <div class="table-responsive" tabindex="0" role="region" aria-label="Lista de inmuebles">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th scope="col"><span class="visually-hidden">Foto</span></th>
          <th scope="col">Inmueble</th>
          <th scope="col">Zona</th>
          <th scope="col" class="text-end">Precio</th>
          <th scope="col">Estado</th>
          <th scope="col" class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inmuebles as $i): ?>
          <tr>
            <td><img class="miniatura-panel" src="<?= e(urlFoto($i['foto'])) ?>" width="72" height="52" alt="" loading="lazy"></td>
            <td>
              <strong><?= e($i['titulo']) ?></strong><br>
              <span class="fs-sm fg-2"><?= e($i['referencia']) ?> · <?= e(TIPOS[$i['tipo']]) ?> · <?= e(OPERACIONES[$i['operacion']]) ?>
                <?php if ($i['mensajes']): ?> · <i class="bi bi-envelope" aria-hidden="true"></i> <?= (int) $i['mensajes'] ?><span class="visually-hidden"> mensajes</span><?php endif; ?>
              </span>
            </td>
            <td><?= e($i['zona']) ?></td>
            <td class="text-end text-nowrap font-tabular-nums"><?= e(precio($i['precio'], $i['operacion'])) ?></td>
            <td>
              <?php if ($i['publicado']): ?>
                <span class="badge badge-subtle theme-success">Publicado</span>
              <?php else: ?>
                <span class="badge badge-subtle theme-secondary">Borrador</span>
              <?php endif; ?>
              <?php if ($i['destacado']): ?><span class="badge badge-subtle theme-warning">★ Destacado</span><?php endif; ?>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <?php if ($i['publicado']): ?>
                  <a class="btn-icon btn-text theme-secondary" href="../inmueble.php?id=<?= (int) $i['id'] ?>" target="_blank" aria-label="Ver en la web: <?= e($i['titulo']) ?>"><i class="bi bi-eye" aria-hidden="true"></i></a>
                <?php endif; ?>
                <a class="btn-icon btn-text theme-primary" href="inmueble.php?id=<?= (int) $i['id'] ?>" aria-label="Editar: <?= e($i['titulo']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                <form method="post" action="borrar.php" data-confirmar="¿Seguro que quieres borrar «<?= e($i['titulo']) ?>» y sus fotos? No se puede deshacer.">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                  <button class="btn-icon btn-text theme-danger" type="submit" aria-label="Borrar: <?= e($i['titulo']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/pie.php'; ?>
