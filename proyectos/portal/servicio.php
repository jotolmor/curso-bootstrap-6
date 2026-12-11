<?php
// =============================================================
// UN SERVICIO: servicio.php?slug=diseno-web
// El slug llega por la dirección ($_GET) y se pasa a la consulta
// como PARÁMETRO (?), nunca pegado al SQL: así no hay inyección SQL.
// =============================================================
require __DIR__ . '/includes/arranque.php';

$slug = (string) ($_GET['slug'] ?? '');
$servicio = consultar_uno('SELECT * FROM servicios WHERE slug = ?', [$slug]);

if ($servicio === null) {
    http_response_code(404);
    require __DIR__ . '/no-encontrado.php';
    exit;
}

$otros = consultar('SELECT slug, titulo, icono FROM servicios WHERE id <> ? ORDER BY orden', [$servicio['id']]);

$titulo = $servicio['titulo'];
$descripcion = $servicio['resumen'];
$migas = [['Servicios', 'servicios.php'], [$servicio['titulo']]];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10">
      <div class="container">
        <div class="row g-8">
          <article class="lg:col-8" aria-labelledby="titulo-pagina">
            <p class="icono-servicio mb-4" aria-hidden="true"><i class="bi bi-<?= e($servicio['icono']) ?>"></i></p>
            <h1 class="fs-4xl fw-bold mb-3" id="titulo-pagina"><?= e($servicio['titulo']) ?></h1>
            <p class="fs-lg fg-2 mb-6"><?= e($servicio['resumen']) ?></p>
            <div class="texto-largo">
              <?= parrafos($servicio['contenido']) ?>
            </div>
          </article>

          <aside class="lg:col-4">
            <div class="card mb-5">
              <div class="card-body">
                <p class="fg-2 mb-1">Precio orientativo</p>
                <p class="fs-3xl fw-bold mb-4">
                  <?= $servicio['precio_desde'] === null ? 'A consultar' : 'Desde ' . e(number_format((float) $servicio['precio_desde'], 0, ',', '.')) . ' €' ?>
                </p>
                <a class="btn-solid theme-primary w-100" href="<?= e(url('contacto.php', ['servicio' => $servicio['slug']])) ?>">Pedir presupuesto</a>
              </div>
            </div>
            <h2 class="fs-lg fw-bold mb-3">Otros servicios</h2>
            <div class="list-group">
<?php foreach ($otros as $otro): ?>
              <a class="list-group-item list-group-item-action" href="<?= e(url('servicio.php', ['slug' => $otro['slug']])) ?>">
                <i class="bi bi-<?= e($otro['icono']) ?> me-2" aria-hidden="true"></i><?= e($otro['titulo']) ?>
              </a>
<?php endforeach; ?>
            </div>
          </aside>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
