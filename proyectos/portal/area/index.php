<?php
// =============================================================
// ÁREA PRIVADA · Panel del usuario.
// exigir_sesion() manda a entrar.php a quien no haya iniciado sesión.
// =============================================================
require __DIR__ . '/../includes/arranque.php';

$usuario = exigir_sesion();

// Solo SUS mensajes: el filtro por usuario_id es lo que impide ver los de otros.
$misMensajes = consultar(
    'SELECT m.asunto, m.creado_en, m.leido, s.titulo AS servicio
       FROM mensajes m
       LEFT JOIN servicios s ON s.id = m.servicio_id
      WHERE m.usuario_id = ?
      ORDER BY m.creado_en DESC',
    [$usuario['id']]
);

$sinLeer = es_admin()
    ? (int) consultar_uno('SELECT COUNT(*) AS total FROM mensajes WHERE leido = 0')['total']
    : 0;

$titulo = 'Mi área';
$migas = [['Mi área']];
require __DIR__ . '/../includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-4 mb-8">
          <div>
            <h1 class="fs-4xl fw-bold mb-1" id="titulo-pagina">Hola, <?= e($usuario['nombre']) ?></h1>
            <p class="fg-2 mb-0">Cliente desde el <?= e(fecha_larga($usuario['creado_en'])) ?>.</p>
          </div>
          <a class="btn-solid theme-primary" href="<?= e(url('contacto.php')) ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nuevo mensaje</a>
        </div>

        <div class="row g-5 mb-8">
          <div class="md:col-4">
            <div class="card h-100">
              <div class="card-body">
                <p class="fg-2 mb-1">Mensajes enviados</p>
                <p class="fs-4xl fw-bold mb-0"><?= count($misMensajes) ?></p>
              </div>
            </div>
          </div>
          <div class="md:col-4">
            <a class="card h-100 tarjeta-elevable enlace-tarjeta" href="<?= e(url('area/perfil.php')) ?>">
              <div class="card-body">
                <p class="fg-2 mb-1">Mi perfil</p>
                <p class="fs-lg fw-semibold mb-0"><i class="bi bi-person-gear" aria-hidden="true"></i> Cambiar nombre o contraseña</p>
              </div>
            </a>
          </div>
<?php if (es_admin()): ?>
          <div class="md:col-4">
            <a class="card h-100 tarjeta-elevable enlace-tarjeta" href="<?= e(url('area/mensajes.php')) ?>">
              <div class="card-body">
                <p class="fg-2 mb-1">Administración</p>
                <p class="fs-lg fw-semibold mb-0">
                  <i class="bi bi-inbox" aria-hidden="true"></i> Mensajes recibidos
                  <?php if ($sinLeer): ?><span class="badge theme-danger"><?= $sinLeer ?> sin leer</span><?php endif; ?>
                </p>
              </div>
            </a>
          </div>
<?php endif; ?>
        </div>

        <h2 class="fs-2xl fw-bold mb-4">Mis mensajes</h2>
<?php if (!$misMensajes): ?>
        <p class="fg-2">Todavía no nos has escrito. <a href="<?= e(url('contacto.php')) ?>">¿Empezamos?</a></p>
<?php else: ?>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr><th scope="col">Asunto</th><th scope="col">Servicio</th><th scope="col">Fecha</th><th scope="col">Estado</th></tr>
            </thead>
            <tbody>
<?php foreach ($misMensajes as $m): ?>
              <tr>
                <td><?= e($m['asunto']) ?></td>
                <td><?= e($m['servicio'] ?? '—') ?></td>
                <td><?= e(fecha_larga($m['creado_en'])) ?></td>
                <td><?= $m['leido'] ? '<span class="badge badge-subtle theme-success">Leído</span>' : '<span class="badge badge-subtle theme-warning">Pendiente</span>' ?></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endif; ?>
      </div>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
