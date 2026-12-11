<?php
/* =========================================================
   admin/mensajes.php: los mensajes del formulario de contacto.
   ========================================================= */

require __DIR__ . '/../includes/arranque.php';
exigirLogin();

// Acciones: marcar como leído / no leído y borrar (siempre por POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    match ($_POST['accion'] ?? '') {
        'leido'    => db()->prepare('UPDATE mensajes SET leido = 1 WHERE id = ?')->execute([$id]),
        'no_leido' => db()->prepare('UPDATE mensajes SET leido = 0 WHERE id = ?')->execute([$id]),
        'borrar'   => db()->prepare('DELETE FROM mensajes WHERE id = ?')->execute([$id]),
        default    => null,
    };
    redirigir('mensajes.php');
}

$mensajes = db()->query(
    'SELECT m.*, i.titulo, i.referencia
     FROM mensajes m LEFT JOIN inmuebles i ON i.id = m.inmueble_id
     ORDER BY m.leido ASC, m.creado DESC'
)->fetchAll();

$titulo = 'Mensajes · Panel · ' . SITIO_NOMBRE;
$activa = 'mensajes';
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="container py-8 vstack gap-6">
  <h1 class="fs-3xl fw-bold mb-0">Mensajes</h1>
  <?php pintarFlash(); ?>

  <?php if (!$mensajes): ?>
    <p class="fg-2">Todavía no ha escrito nadie.</p>
  <?php endif; ?>

  <?php foreach ($mensajes as $m): ?>
    <article class="card<?= $m['leido'] ? '' : ' border-primary' ?>">
      <div class="card-body vstack gap-3">
        <div class="d-flex flex-wrap justify-content-between gap-2">
          <div>
            <h2 class="fs-lg fw-bold mb-0">
              <?php if (!$m['leido']): ?><span class="badge theme-primary">Nuevo</span><?php endif; ?>
              <?= e($m['nombre']) ?>
            </h2>
            <p class="fs-sm fg-2 mb-0">
              <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
              <?php if ($m['telefono']): ?> · <a href="tel:<?= e(str_replace(' ', '', $m['telefono'])) ?>"><?= e($m['telefono']) ?></a><?php endif; ?>
            </p>
          </div>
          <p class="fs-sm fg-3 mb-0"><time datetime="<?= e(date('c', strtotime($m['creado']))) ?>"><?= e(date('d/m/Y H:i', strtotime($m['creado']))) ?></time></p>
        </div>
        <p class="fs-sm mb-0">
          <?php if ($m['inmueble_id']): ?>
            <i class="bi bi-house" aria-hidden="true"></i> Sobre <a href="inmueble.php?id=<?= (int) $m['inmueble_id'] ?>"><?= e($m['referencia']) ?> · <?= e($m['titulo']) ?></a>
          <?php else: ?>
            <i class="bi bi-chat" aria-hidden="true"></i> Contacto general
          <?php endif; ?>
        </p>
        <p class="mb-0" style="white-space: pre-line"><?= e($m['mensaje']) ?></p>
        <div class="d-flex flex-wrap gap-2">
          <form method="post">
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <input type="hidden" name="accion" value="<?= $m['leido'] ? 'no_leido' : 'leido' ?>">
            <button class="btn-outline theme-secondary btn-sm" type="submit"><?= $m['leido'] ? 'Marcar como no leído' : '<i class="bi bi-check2" aria-hidden="true"></i> Marcar como leído' ?></button>
          </form>
          <form method="post" data-confirmar="¿Borrar el mensaje de <?= e($m['nombre']) ?>?">
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <input type="hidden" name="accion" value="borrar">
            <button class="btn-text theme-danger btn-sm" type="submit"><i class="bi bi-trash" aria-hidden="true"></i> Borrar</button>
          </form>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../includes/pie.php'; ?>
