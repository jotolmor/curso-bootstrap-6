<?php
// =============================================================
// INICIO del portal
// =============================================================
require __DIR__ . '/includes/arranque.php';

// Datos de la base de datos para la portada.
$servicios = consultar('SELECT slug, titulo, icono, resumen FROM servicios ORDER BY orden LIMIT 3');
$noticias  = consultar(
    'SELECT n.slug, n.titulo, n.resumen, n.imagen, n.publicada_en, c.nombre AS categoria
       FROM noticias n
       JOIN categorias c ON c.id = n.categoria_id
      ORDER BY n.publicada_en DESC
      LIMIT 3'
);

$titulo = 'Consultoría digital para pymes';
require __DIR__ . '/includes/cabecera.php';
?>

    <!-- ---------- Hero ---------- -->
    <section class="hero-portal py-12" aria-labelledby="titulo-hero">
      <div class="container py-8">
        <div class="row g-8 align-items-center">
          <div class="lg:col-7">
            <p class="badge badge-subtle theme-primary mb-3">Consultoría digital para pymes</p>
            <h1 class="fs-5xl fw-bold lh-1 mb-4" id="titulo-hero">Tu negocio, a la vista de quien lo busca</h1>
            <p class="fs-lg fg-2 mb-6">Webs, tiendas online y formación para pequeñas empresas. Sin jerga, sin permanencias y con alguien al otro lado del teléfono.</p>
            <div class="d-flex flex-wrap gap-3">
              <a class="btn-solid theme-primary btn-lg" href="<?= e(url('contacto.php')) ?>">Pide presupuesto</a>
              <a class="btn-outline theme-secondary btn-lg" href="<?= e(url('servicios.php')) ?>">Ver servicios</a>
            </div>
          </div>
          <div class="lg:col-5">
            <img class="img-fluid rounded-7 shadow-lg" src="https://picsum.photos/seed/atalaya/720/540" width="720" height="540" alt="Equipo trabajando con portátiles en una mesa" fetchpriority="high">
          </div>
        </div>
      </div>
    </section>

    <!-- ---------- Cifras ---------- -->
    <section class="py-8 border-bottom" aria-label="Algunas cifras">
      <div class="container">
        <ul class="row g-5 list-unstyled mb-0 text-center">
          <li class="col-6 md:col-3"><p class="fs-3xl fw-bold mb-0">80+</p><p class="fg-2 mb-0">proyectos entregados</p></li>
          <li class="col-6 md:col-3"><p class="fs-3xl fw-bold mb-0">40</p><p class="fg-2 mb-0">clientes activos</p></li>
          <li class="col-6 md:col-3"><p class="fs-3xl fw-bold mb-0">24 h</p><p class="fg-2 mb-0">para resolver averías</p></li>
          <li class="col-6 md:col-3"><p class="fs-3xl fw-bold mb-0">4,9 ★</p><p class="fg-2 mb-0">valoración media</p></li>
        </ul>
      </div>
    </section>

    <!-- ---------- Servicios destacados (de la base de datos) ---------- -->
    <section class="py-12" aria-labelledby="titulo-servicios">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-8">
          <h2 class="fs-3xl fw-bold mb-0" id="titulo-servicios">Qué hacemos</h2>
          <a class="fw-semibold" href="<?= e(url('servicios.php')) ?>">Todos los servicios <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="row g-5">
<?php foreach ($servicios as $servicio): ?>
          <div class="md:col-4">
            <article class="card h-100 tarjeta-elevable">
              <div class="card-body">
                <p class="icono-servicio mb-4" aria-hidden="true"><i class="bi bi-<?= e($servicio['icono']) ?>"></i></p>
                <h3 class="fs-xl fw-bold">
                  <a class="stretched-link enlace-tarjeta" href="<?= e(url('servicio.php', ['slug' => $servicio['slug']])) ?>"><?= e($servicio['titulo']) ?></a>
                </h3>
                <p class="fg-2 mb-0"><?= e($servicio['resumen']) ?></p>
              </div>
            </article>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ---------- Últimas noticias (de la base de datos) ---------- -->
    <section class="py-12 bg-1" aria-labelledby="titulo-noticias">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-8">
          <h2 class="fs-3xl fw-bold mb-0" id="titulo-noticias">Últimas noticias</h2>
          <a class="fw-semibold" href="<?= e(url('noticias.php')) ?>">Todas las noticias <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="row g-5">
<?php foreach ($noticias as $noticia): ?>
          <div class="md:col-4">
<?php require __DIR__ . '/includes/tarjeta-noticia.php'; ?>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ---------- Llamada a la acción ---------- -->
    <section class="py-12" aria-labelledby="titulo-cta">
      <div class="container">
        <div class="cta-portal rounded-7 p-8 md:p-10 text-center" data-bs-theme="dark">
          <h2 class="fs-3xl fw-bold mb-3" id="titulo-cta">¿Hablamos de tu proyecto?</h2>
          <p class="fs-lg fg-2 mb-6">Cuéntanos qué necesitas y te respondemos en un día laborable.</p>
          <a class="btn-solid theme-primary btn-lg" href="<?= e(url('contacto.php')) ?>">Escríbenos</a>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
