<?php
// =========================================================
// Detalle de un pedido: pedido.php?id=5
// Solo lo ve su dueño (o un administrador). Sin esta
// comprobación, cambiando el número de la URL verías los
// pedidos de otras personas (fallo «IDOR»).
// =========================================================
require __DIR__ . '/inc/funciones.php';

$u  = exigir_login();
$id = (int) ($_GET['id'] ?? 0);

$consulta = db()->prepare('SELECT * FROM pedidos WHERE id = ? AND (usuario_id = ? OR ? = 1)');
$consulta->execute([$id, $u['id'], es_admin() ? 1 : 0]);
$pedido = $consulta->fetch();

if (!$pedido) {
    http_response_code(404);
    flash('warning', 'No encontramos ese pedido en tu cuenta.');
    redirigir('cuenta.php');
}

$consulta = db()->prepare('SELECT * FROM pedido_lineas WHERE pedido_id = ? ORDER BY id');
$consulta->execute([$id]);
$lineas = $consulta->fetchAll();
$productosCent = (int) $pedido['total_cent'] - (int) $pedido['envio_cent'];

$titulo = 'Pedido n.º ' . $id;
$activo = 'cuenta';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <?= migas(['Mi cuenta' => 'cuenta.php', 'Pedido n.º ' . $id => null]) ?>

  <div class="d-flex flex-wrap align-items-center gap-3 mt-4 mb-6">
    <h1 class="fs-4xl fw-bold mb-0">Pedido n.º <?= $id ?></h1>
    <?= estado_pedido($pedido['estado']) ?>
  </div>

  <?php if ($pedido['estado'] === 'pendiente' && $pedido['metodo_pago'] === 'transferencia'): ?>
    <div class="alert theme-info align-items-center">
      <i class="bi bi-bank" aria-hidden="true"></i>
      <p class="mb-0">Haz la transferencia de <strong><?= euros((int) $pedido['total_cent']) ?></strong> indicando «Pedido <?= $id ?>». (Es un ejemplo: no hay cuenta real.)</p>
    </div>
  <?php endif; ?>

  <div class="row g-8">
    <div class="lg:col-8">
      <div class="table-responsive" tabindex="0" role="region" aria-labelledby="capLineas">
        <table class="table align-middle">
          <caption id="capLineas">Realizado el <?= fecha($pedido['creado']) ?></caption>
          <thead>
            <tr>
              <th scope="col">Producto</th>
              <th scope="col" class="text-end">Precio</th>
              <th scope="col" class="text-end">Cantidad</th>
              <th scope="col" class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody class="font-tabular-nums">
            <?php foreach ($lineas as $l): ?>
              <tr>
                <td><a href="producto.php?id=<?= (int) $l['producto_id'] ?>"><?= e($l['nombre']) ?></a></td>
                <td class="text-end"><?= euros((int) $l['precio_cent']) ?></td>
                <td class="text-end"><?= (int) $l['cantidad'] ?></td>
                <td class="text-end"><?= euros($l['precio_cent'] * $l['cantidad']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="font-tabular-nums">
            <tr><th scope="row" colspan="3" class="text-end fw-normal">Productos</th><td class="text-end"><?= euros($productosCent) ?></td></tr>
            <tr><th scope="row" colspan="3" class="text-end fw-normal">Envío</th><td class="text-end"><?= $pedido['envio_cent'] ? euros((int) $pedido['envio_cent']) : 'Gratis' ?></td></tr>
            <tr><th scope="row" colspan="3" class="text-end">Total</th><td class="text-end fw-bold"><?= euros((int) $pedido['total_cent']) ?></td></tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="lg:col-4">
      <div class="card">
        <div class="card-body vstack gap-2">
          <h2 class="fs-lg fw-bold mb-1">Envío a</h2>
          <p class="mb-0"><?= e($pedido['nombre']) ?><br>
            <?= e($pedido['direccion']) ?><br>
            <?= e($pedido['cp']) ?> <?= e($pedido['ciudad']) ?><br>
            <i class="bi bi-telephone" aria-hidden="true"></i> <?= e($pedido['telefono']) ?></p>
          <?php if ($pedido['notas'] !== ''): ?>
            <p class="fs-sm fg-2 mb-0"><strong>Notas:</strong> <?= e($pedido['notas']) ?></p>
          <?php endif; ?>
          <p class="fs-sm fg-3 mb-0 border-top pt-2">Pago: <?= $pedido['metodo_pago'] === 'tarjeta' ? 'tarjeta (simulada)' : 'transferencia' ?></p>
        </div>
      </div>
      <a class="btn-text theme-secondary mt-4" href="cuenta.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Todos mis pedidos</a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
