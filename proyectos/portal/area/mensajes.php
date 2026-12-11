<?php
// =============================================================
// ÁREA PRIVADA · Mensajes recibidos (solo administración).
// exigir_admin() comprueba el ROL en el servidor: ocultar el enlace
// en el menú no basta, porque cualquiera puede escribir la dirección.
// =============================================================
require __DIR__ . '/../includes/arranque.php';

exigir_admin();

// Marcar como leído / no leído (POST + CSRF: cambia datos).
if (es_post()) {
    comprobar_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $leido = ($_POST['leido'] ?? '') === '1' ? 1 : 0;
    ejecutar('UPDATE mensajes SET leido = ? WHERE id = ?', [$leido, $id]);
    redirigir('area/mensajes.php');
}

$mensajes = consultar(
    'SELECT m.*, s.titulo AS servicio
       FROM mensajes m
       LEFT JOIN servicios s ON s.id = m.servicio_id
      ORDER BY m.leido, m.creado_en DESC'
);

$titulo = 'Mensajes recibidos';
$migas = [['Mi área', 'area/index.php'], ['Mensajes recibidos']];
require __DIR__ . '/../includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <h1 class="fs-4xl fw-bold mb-2" id="titulo-pagina">Mensajes recibidos</h1>
        <p class="fg-2 mb-8">Los que llegan desde la página de contacto. Primero los pendientes.</p>

<?php if (!$mensajes): ?>
        <p class="fg-2">No ha llegado ningún mensaje todavía.</p>
<?php endif; ?>

        <div class="vstack gap-4">
<?php foreach ($mensajes as $m): ?>
          <article class="card<?= $m['leido'] ? '' : ' mensaje-nuevo' ?>">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                  <h2 class="fs-lg fw-bold mb-1"><?= e($m['asunto']) ?></h2>
                  <p class="fs-sm fg-2 mb-0">
                    <?= e($m['nombre']) ?> · <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
                    · <?= e(fecha_larga($m['creado_en'])) ?>
                    <?php if ($m['servicio']): ?>· <span class="badge badge-subtle theme-primary"><?= e($m['servicio']) ?></span><?php endif; ?>
                    <?php if (!$m['usuario_id']): ?>· <span class="fg-3">sin cuenta</span><?php endif; ?>
                  </p>
                </div>
                <form method="post" action="<?= e(url('area/mensajes.php')) ?>">
                  <?= campo_csrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
<?php if ($m['leido']): ?>
                  <input type="hidden" name="leido" value="0">
                  <button class="btn-outline theme-secondary btn-sm" type="submit">Marcar como pendiente</button>
<?php else: ?>
                  <input type="hidden" name="leido" value="1">
                  <button class="btn-solid theme-success btn-sm" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Marcar como leído</button>
<?php endif; ?>
                </form>
              </div>
              <div class="texto-largo mb-0"><?= parrafos($m['mensaje']) ?></div>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
