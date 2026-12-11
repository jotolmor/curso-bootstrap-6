<?php
// =============================================================
// SERVICIOS: listado completo, sacado de la tabla "servicios".
// =============================================================
require __DIR__ . '/includes/arranque.php';

$servicios = consultar('SELECT slug, titulo, icono, resumen, precio_desde FROM servicios ORDER BY orden');

$titulo = 'Servicios';
$descripcion = 'Diseño web, tiendas online, SEO, mantenimiento, formación y ciberseguridad para pymes.';
$migas = [['Servicios']];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <header class="mb-8" style="max-width: 46rem">
          <h1 class="fs-4xl fw-bold mb-3" id="titulo-pagina">Servicios</h1>
          <p class="fs-lg fg-2 mb-0">Todo lo que una pyme necesita para estar en internet, por separado o en paquete. Precios orientativos sin IVA.</p>
        </header>

        <div class="row g-5">
<?php foreach ($servicios as $servicio): ?>
          <div class="md:col-6 lg:col-4">
            <article class="card h-100 tarjeta-elevable">
              <div class="card-body d-flex flex-column">
                <p class="icono-servicio mb-4" aria-hidden="true"><i class="bi bi-<?= e($servicio['icono']) ?>"></i></p>
                <h2 class="fs-xl fw-bold">
                  <a class="stretched-link enlace-tarjeta" href="<?= e(url('servicio.php', ['slug' => $servicio['slug']])) ?>"><?= e($servicio['titulo']) ?></a>
                </h2>
                <p class="fg-2"><?= e($servicio['resumen']) ?></p>
                <p class="mt-auto mb-0 fw-semibold">
<?php if ($servicio['precio_desde'] === null): ?>
                  Precio a consultar
<?php else: ?>
                  Desde <?= e(number_format((float) $servicio['precio_desde'], 0, ',', '.')) ?> €
<?php endif; ?>
                </p>
              </div>
            </article>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
