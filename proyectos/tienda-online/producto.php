<?php
// =========================================================
// Ficha de producto: producto.php?id=3
// =========================================================
require __DIR__ . '/inc/funciones.php';

$id = (int) ($_GET['id'] ?? 0);

$consulta = db()->prepare(
    'SELECT p.*, c.nombre AS categoria, c.slug AS categoria_slug
       FROM productos p
       JOIN categorias c ON c.id = p.categoria_id
      WHERE p.id = ? AND p.activo = 1'
);
$consulta->execute([$id]);
$p = $consulta->fetch();

if (!$p) {
    http_response_code(404);
    $titulo = 'Producto no encontrado';
    require __DIR__ . '/inc/cabecera.php';
    echo '<div class="container py-12 text-center"><h1 class="fs-3xl fw-bold">Este producto no existe 🥀</h1>'
       . '<p class="fg-2">Puede que lo hayamos retirado.</p>'
       . '<a class="btn-solid theme-primary" href="catalogo.php">Ir al catálogo</a></div>';
    require __DIR__ . '/inc/pie.php';
    exit;
}

// Otros productos de la misma categoría
$consulta = db()->prepare(
    'SELECT * FROM productos
      WHERE activo = 1 AND categoria_id = ? AND id <> ?
      ORDER BY destacado DESC, RAND()
      LIMIT 4'
);
$consulta->execute([$p['categoria_id'], $p['id']]);
$relacionados = $consulta->fetchAll();

$stock    = (int) $p['stock'];
$enCesta  = carrito()[$p['id']] ?? 0;
$maximo   = max(0, min(99, $stock - $enCesta));

$titulo = $p['nombre'];
$activo = 'cat-' . $p['categoria_slug'];
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <?= migas([
      'Inicio' => 'index.php',
      $p['categoria'] => 'catalogo.php?cat=' . urlencode($p['categoria_slug']),
      $p['nombre'] => null,
  ]) ?>

  <div class="row g-8 mt-2">
    <div class="md:col-6">
      <img class="w-100 h-auto ratio-1x1 object-fit-cover rounded-7" src="<?= e(imagen_url($p['imagen'])) ?>" width="600" height="600" alt="<?= e($p['nombre']) ?> (foto de muestra)">
    </div>

    <div class="md:col-6 vstack gap-4">
      <div>
        <h1 class="fs-4xl fw-bold mb-2"><?= e($p['nombre']) ?></h1>
        <a class="badge badge-subtle theme-success text-decoration-none" href="catalogo.php?cat=<?= urlencode($p['categoria_slug']) ?>"><?= e($p['categoria']) ?></a>
      </div>

      <p class="d-flex align-items-baseline gap-3 mb-0">
        <span class="fs-4xl fw-bold font-tabular-nums"><span class="visually-hidden">Precio: </span><?= euros((int) $p['precio_cent']) ?></span>
        <?php if ($p['precio_antes_cent']): ?>
          <s class="fs-lg fg-3"><span class="visually-hidden">Antes: </span><?= euros((int) $p['precio_antes_cent']) ?></s>
        <?php endif; ?>
      </p>

      <p class="mb-0">
        <?php if ($stock < 1): ?>
          <span class="fg-danger fw-semibold"><i class="bi bi-x-circle" aria-hidden="true"></i> Agotado</span>
        <?php elseif ($stock <= 5): ?>
          <span class="fg-warning fw-semibold"><i class="bi bi-exclamation-circle" aria-hidden="true"></i> Solo quedan <?= $stock ?></span>
        <?php else: ?>
          <span class="fg-success fw-semibold"><i class="bi bi-check-circle" aria-hidden="true"></i> En stock</span>
        <?php endif; ?>
      </p>

      <p class="fs-lg fg-2 mb-0"><?= nl2br(e($p['descripcion'])) ?></p>

      <?php if ($maximo > 0): ?>
        <!-- Añadir al carrito: POST a carrito.php con el token CSRF -->
        <form method="post" action="carrito.php" class="d-flex flex-wrap align-items-end gap-3">
          <?= csrf_campo() ?>
          <input type="hidden" name="accion" value="anadir">
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <div class="form-field">
            <label class="form-label" for="cantidad">Cantidad</label>
            <input type="number" class="form-control cantidad" id="cantidad" name="cantidad" value="1" min="1" max="<?= $maximo ?>" inputmode="numeric" required>
          </div>
          <button type="submit" class="btn-solid theme-primary btn-lg flex-grow-1"><i class="bi bi-bag-plus" aria-hidden="true"></i> Añadir al carrito</button>
        </form>
        <?php if ($enCesta): ?>
          <p class="fs-sm fg-3 mb-0">Ya tienes <?= (int) $enCesta ?> en el <a href="carrito.php">carrito</a>.</p>
        <?php endif; ?>
      <?php elseif ($stock > 0): ?>
        <div class="alert theme-info mb-0"><p class="mb-0">Ya tienes en el <a href="carrito.php">carrito</a> todas las unidades que nos quedan.</p></div>
      <?php else: ?>
        <button type="button" class="btn-solid theme-secondary btn-lg" disabled>No disponible</button>
      <?php endif; ?>

      <ul class="list-unstyled fg-2 vstack gap-2 border-top pt-4 mb-0">
        <li><i class="bi bi-truck" aria-hidden="true"></i> Envío <?= euros(ENVIO_CENT) ?>, gratis desde <?= euros(ENVIO_GRATIS_DESDE_CENT) ?></li>
        <li><i class="bi bi-box-seam" aria-hidden="true"></i> Llega en 2-4 días laborables</li>
      </ul>
    </div>
  </div>

  <?php if ($relacionados): ?>
    <section class="mt-12" aria-labelledby="titRelacionados">
      <h2 class="fs-2xl fw-bold mb-6" id="titRelacionados">También te puede gustar</h2>
      <div class="row row-cols-2 lg:row-cols-4 g-5">
        <?php foreach ($relacionados as $p) { require __DIR__ . '/inc/tarjeta-producto.php'; } ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
