<?php
// =========================================================
// Carrito. Recibe acciones por POST y, tras hacerlas,
// redirige (patrón POST → redirect → GET): así, si recargas
// la página, no se añade el producto otra vez.
// =========================================================
require __DIR__ . '/inc/funciones.php';

if (es_post()) {
    csrf_comprobar();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'anadir') {
        $id       = (int) ($_POST['id'] ?? 0);
        $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));

        $consulta = db()->prepare('SELECT nombre, stock FROM productos WHERE id = ? AND activo = 1');
        $consulta->execute([$id]);
        $p = $consulta->fetch();

        if (!$p || $p['stock'] < 1) {
            flash('warning', 'Ese producto no está disponible.');
        } else {
            $nueva = min((int) $p['stock'], (carrito()[$id] ?? 0) + $cantidad);
            carrito_poner($id, $nueva);
            flash('success', '«' . $p['nombre'] . '» está en tu carrito.');
        }
        redirigir('carrito.php');
    }

    if ($accion === 'actualizar') {
        foreach ((array) ($_POST['cantidades'] ?? []) as $id => $cantidad) {
            if (isset(carrito()[(int) $id])) {
                carrito_poner((int) $id, (int) $cantidad);
            }
        }
        flash('info', 'Carrito actualizado.');
        redirigir('carrito.php');
    }

    if ($accion === 'quitar') {
        carrito_poner((int) ($_POST['id'] ?? 0), 0);
        flash('info', 'Producto quitado del carrito.');
        redirigir('carrito.php');
    }

    if ($accion === 'vaciar') {
        carrito_vaciar();
        redirigir('carrito.php');
    }

    redirigir('carrito.php');
}

$carrito = carrito_detalle();   // ajusta cantidades al stock
foreach ($carrito['avisos'] as $aviso) {
    flash('warning', $aviso);
}
$faltaParaGratis = ENVIO_GRATIS_DESDE_CENT - $carrito['productos_cent'];

$titulo = 'Tu carrito';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <h1 class="fs-4xl fw-bold mb-6"><i class="bi bi-bag" aria-hidden="true"></i> Tu carrito</h1>

  <?php if (!$carrito['lineas']): ?>
    <div class="text-center py-12 bg-2 rounded-7">
      <i class="bi bi-bag fs-4xl fg-3" aria-hidden="true"></i>
      <p class="fs-lg fw-semibold mt-3 mb-1">Tu carrito está vacío</p>
      <p class="fg-2 mb-4">¡Elige una planta! 🌱</p>
      <a class="btn-solid theme-primary" href="catalogo.php">Ir al catálogo</a>
    </div>
  <?php else: ?>
    <div class="row g-8">
      <div class="lg:col-8">
        <?php if ($faltaParaGratis > 0): ?>
          <div class="alert theme-info align-items-center">
            <i class="bi bi-truck" aria-hidden="true"></i>
            <p class="mb-0">Te faltan <strong><?= euros($faltaParaGratis) ?></strong> para el envío gratis.</p>
          </div>
        <?php else: ?>
          <div class="alert theme-success align-items-center">
            <i class="bi bi-check-circle" aria-hidden="true"></i>
            <p class="mb-0">¡Tienes <strong>envío gratis</strong>!</p>
          </div>
        <?php endif; ?>

        <!-- Un solo formulario para actualizar todas las cantidades -->
        <form method="post" action="carrito.php" id="formCarrito">
          <?= csrf_campo() ?>
          <input type="hidden" name="accion" value="actualizar">
        </form>

        <div class="table-responsive" tabindex="0" role="region" aria-labelledby="capCarrito">
          <table class="table align-middle">
            <caption id="capCarrito" class="visually-hidden">Productos de tu carrito</caption>
            <thead>
              <tr>
                <th scope="col">Producto</th>
                <th scope="col" class="text-end">Precio</th>
                <th scope="col" class="text-center">Cantidad</th>
                <th scope="col" class="text-end">Subtotal</th>
                <th scope="col"><span class="visually-hidden">Quitar</span></th>
              </tr>
            </thead>
            <tbody class="font-tabular-nums">
              <?php foreach ($carrito['lineas'] as $l): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      <img src="<?= e(imagen_url($l['imagen'])) ?>" width="56" height="56" class="rounded-3 object-fit-cover flex-shrink-0" alt="">
                      <a class="fw-semibold" href="producto.php?id=<?= (int) $l['id'] ?>"><?= e($l['nombre']) ?></a>
                    </div>
                  </td>
                  <td class="text-end"><?= euros((int) $l['precio_cent']) ?></td>
                  <td class="text-center">
                    <label class="visually-hidden" for="cant<?= (int) $l['id'] ?>">Cantidad de <?= e($l['nombre']) ?></label>
                    <input form="formCarrito" type="number" class="form-control cantidad mx-auto" id="cant<?= (int) $l['id'] ?>"
                           name="cantidades[<?= (int) $l['id'] ?>]" value="<?= (int) $l['cantidad'] ?>" min="0" max="<?= (int) $l['stock'] ?>" inputmode="numeric">
                  </td>
                  <td class="text-end fw-semibold"><?= euros((int) $l['subtotal_cent']) ?></td>
                  <td class="text-end">
                    <form method="post" action="carrito.php">
                      <?= csrf_campo() ?>
                      <input type="hidden" name="accion" value="quitar">
                      <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                      <button type="submit" class="btn-text theme-danger btn-icon" aria-label="Quitar <?= e($l['nombre']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between gap-3">
          <a class="btn-text theme-secondary" href="catalogo.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Seguir comprando</a>
          <div class="d-flex gap-2">
            <form method="post" action="carrito.php">
              <?= csrf_campo() ?>
              <input type="hidden" name="accion" value="vaciar">
              <button type="submit" class="btn-text theme-danger">Vaciar carrito</button>
            </form>
            <button type="submit" form="formCarrito" class="btn-outline theme-secondary"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Actualizar cantidades</button>
          </div>
        </div>
      </div>

      <div class="lg:col-4">
        <?php require __DIR__ . '/inc/resumen.php'; ?>
        <a class="btn-solid theme-primary btn-lg w-100 mt-4" href="checkout.php">Tramitar pedido <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <?php if (!usuario()): ?>
          <p class="fs-sm fg-3 mt-3 mb-0 text-center">Te pediremos entrar o crear una cuenta.</p>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
