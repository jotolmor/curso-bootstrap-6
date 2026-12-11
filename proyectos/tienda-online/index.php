<?php
// =========================================================
// Portada: presentación, categorías y productos destacados.
// =========================================================
require __DIR__ . '/inc/funciones.php';

$categorias = db()->query(
    'SELECT c.*, COUNT(p.id) AS total
       FROM categorias c
       LEFT JOIN productos p ON p.categoria_id = c.id AND p.activo = 1
      GROUP BY c.id
      ORDER BY c.id'
)->fetchAll();

$destacados = db()->query(
    'SELECT * FROM productos
      WHERE activo = 1 AND destacado = 1
      ORDER BY creado DESC, id
      LIMIT 4'
)->fetchAll();

$titulo = 'Plantas a domicilio';
$activo = 'inicio';
require __DIR__ . '/inc/cabecera.php';
?>

<section class="portada">
  <div class="container py-12">
    <div class="row g-8 align-items-center">
      <div class="lg:col-6">
        <span class="badge badge-subtle theme-success mb-4"><i class="bi bi-truck" aria-hidden="true"></i> Envío gratis desde <?= euros(ENVIO_GRATIS_DESDE_CENT) ?></span>
        <h1 class="fs-5xl fw-bold lh-1 text-balance">Plantas sanas, enviadas con mimo a tu casa</h1>
        <p class="fs-lg fg-2 my-6">Cultivamos cada planta sin prisas y te la mandamos en su maceta, lista para colocar. Si llega dañada, te enviamos otra.</p>
        <div class="d-flex flex-wrap gap-3">
          <a class="btn-solid theme-primary btn-lg" href="catalogo.php">Ver el catálogo</a>
          <a class="btn-outline theme-secondary btn-lg" href="catalogo.php?cat=suculentas">Plantas fáciles</a>
        </div>
      </div>
      <div class="lg:col-6">
        <img class="w-100 h-auto rounded-7 object-fit-cover portada-foto" src="https://picsum.photos/seed/hr-portada/900/650" width="900" height="650" alt="Rincón de un salón lleno de plantas (foto de muestra)">
      </div>
    </div>
  </div>
</section>

<div class="container vstack gap-12 pt-12">

  <section aria-labelledby="titCategorias">
    <h2 class="fs-3xl fw-bold mb-6" id="titCategorias">Compra por categoría</h2>
    <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-4 g-4">
      <?php foreach ($categorias as $c): ?>
        <div class="col">
          <a class="card h-100 text-decoration-none tarjeta-categoria" href="catalogo.php?cat=<?= urlencode($c['slug']) ?>">
            <div class="card-body vstack gap-2">
              <i class="bi <?= e($c['icono']) ?> fs-3xl fg-success" aria-hidden="true"></i>
              <span class="fs-lg fw-bold fg-1"><?= e($c['nombre']) ?></span>
              <span class="fg-2 fs-sm"><?= e($c['descripcion']) ?></span>
              <span class="fs-sm fg-3 mt-auto"><?= (int) $c['total'] ?> productos</span>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section aria-labelledby="titDestacados">
    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-3 mb-6">
      <h2 class="fs-3xl fw-bold mb-0" id="titDestacados">Las favoritas de la casa</h2>
      <a class="btn-text theme-primary" href="catalogo.php">Ver todo <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-4 g-5">
      <?php foreach ($destacados as $p) { require __DIR__ . '/inc/tarjeta-producto.php'; } ?>
    </div>
  </section>

  <section class="row g-4 text-center" aria-label="Ventajas">
    <div class="md:col-4"><div class="p-6 rounded-7 bg-2 h-100"><i class="bi bi-box-seam fs-3xl fg-success" aria-hidden="true"></i><p class="fw-bold mt-2 mb-1">Embalaje sin plásticos</p><p class="fg-2 mb-0 fs-sm">Caja de cartón y maceta bien sujeta.</p></div></div>
    <div class="md:col-4"><div class="p-6 rounded-7 bg-2 h-100"><i class="bi bi-chat-heart fs-3xl fg-success" aria-hidden="true"></i><p class="fw-bold mt-2 mb-1">Consejos de cuidado</p><p class="fg-2 mb-0 fs-sm">Cada ficha te dice luz, riego y trucos.</p></div></div>
    <div class="md:col-4"><div class="p-6 rounded-7 bg-2 h-100"><i class="bi bi-arrow-repeat fs-3xl fg-success" aria-hidden="true"></i><p class="fw-bold mt-2 mb-1">Garantía de llegada</p><p class="fg-2 mb-0 fs-sm">Si llega dañada, te enviamos otra.</p></div></div>
  </section>

</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
