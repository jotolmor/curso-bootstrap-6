<?php
/* =========================================================
   index.php: la portada.
   Buscador rápido + inmuebles destacados + llamada a vender.
   ========================================================= */

require __DIR__ . '/includes/arranque.php';

$destacados = destacados(3);
$zonas = zonas();
$total = (int) db()->query('SELECT COUNT(*) FROM inmuebles WHERE publicado = 1')->fetchColumn();

$titulo = SITIO_NOMBRE . ' · Pisos y casas en venta y alquiler';
$activa = 'inicio';
require __DIR__ . '/includes/cabecera.php';
?>

<!-- ---------- Hero con buscador ---------- -->
<section class="hero-inmobiliaria py-12" aria-labelledby="tituloHero">
  <div class="container py-8">
    <div class="row">
      <div class="lg:col-8">
        <p class="badge badge-subtle theme-primary mb-3"><?= $total ?> inmuebles disponibles</p>
        <h1 class="fs-5xl fw-bold lh-1 mb-4" id="tituloHero">Tu próxima casa está más cerca de lo que crees</h1>
        <p class="fs-lg fg-2 mb-6">Pisos, áticos, chalets y locales en venta y alquiler, con fotos de verdad y sin letra pequeña.</p>
      </div>
    </div>

    <form class="card shadow-lg" action="inmuebles.php" method="get" role="search" aria-label="Buscar inmuebles">
      <div class="card-body">
        <div class="row g-4 align-items-end">
          <div class="md:col-6 lg:col-3 form-field">
            <label class="form-label" for="buscaOperacion">Quiero</label>
            <select class="form-control" id="buscaOperacion" name="operacion">
              <option value="venta">Comprar</option>
              <option value="alquiler">Alquilar</option>
            </select>
          </div>
          <div class="md:col-6 lg:col-3 form-field">
            <label class="form-label" for="buscaTipo">Tipo</label>
            <select class="form-control" id="buscaTipo" name="tipo">
              <option value="">Todos</option>
              <?php foreach (TIPOS as $valor => $texto): ?>
                <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="md:col-6 lg:col-3 form-field">
            <label class="form-label" for="buscaZona">Zona</label>
            <select class="form-control" id="buscaZona" name="zona">
              <option value="">Todas</option>
              <?php foreach ($zonas as $zona): ?>
                <option value="<?= (int) $zona['id'] ?>"><?= e($zona['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="md:col-6 lg:col-3">
            <button class="btn-solid theme-primary btn-lg w-100" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Buscar</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<!-- ---------- Destacados ---------- -->
<section class="py-12" aria-labelledby="tituloDestacados">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-6">
      <div>
        <h2 class="fs-3xl fw-bold mb-1" id="tituloDestacados">Destacados de la semana</h2>
        <p class="fg-2 mb-0">Los que más visitas están teniendo.</p>
      </div>
      <a class="btn-outline theme-secondary" href="inmuebles.php">Ver todos <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="row row-cols-1 md:row-cols-2 lg:row-cols-3 g-5">
      <?php foreach ($destacados as $i): ?>
        <div class="col"><?php require __DIR__ . '/includes/tarjeta.php'; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ---------- Por qué nosotros ---------- -->
<section class="py-12 bg-2" aria-labelledby="tituloVentajas">
  <div class="container">
    <h2 class="fs-3xl fw-bold text-center mb-8" id="tituloVentajas">¿Por qué <?= e(SITIO_NOMBRE) ?>?</h2>
    <div class="row g-6 text-center">
      <div class="md:col-4">
        <i class="bi bi-camera fs-4xl fg-primary" aria-hidden="true"></i>
        <h3 class="fs-xl fw-bold mt-3">Fotos reales</h3>
        <p class="fg-2 mb-0">Lo que ves es lo que hay. Sin grandes angulares ni filtros milagrosos.</p>
      </div>
      <div class="md:col-4">
        <i class="bi bi-cash-coin fs-4xl fg-primary" aria-hidden="true"></i>
        <h3 class="fs-xl fw-bold mt-3">Precio claro</h3>
        <p class="fg-2 mb-0">El precio que anunciamos es el precio. Sin gastos escondidos al final.</p>
      </div>
      <div class="md:col-4">
        <i class="bi bi-chat-heart fs-4xl fg-primary" aria-hidden="true"></i>
        <h3 class="fs-xl fw-bold mt-3">Respuesta en 24 h</h3>
        <p class="fg-2 mb-0">Escríbenos desde cualquier ficha y te contestamos en un día laborable.</p>
      </div>
    </div>
  </div>
</section>

<!-- ---------- ¿Quieres vender? ---------- -->
<section class="py-12" aria-labelledby="tituloVender">
  <div class="container">
    <div class="card bg-subtle-primary border-0">
      <div class="card-body p-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-4">
          <div>
            <h2 class="fs-2xl fw-bold mb-1" id="tituloVender">¿Quieres vender o alquilar tu casa?</h2>
            <p class="fg-2 mb-0">Te la valoramos gratis y sin compromiso.</p>
          </div>
          <a class="btn-solid theme-primary btn-lg" href="contacto.php">Pedir valoración</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/pie.php'; ?>
