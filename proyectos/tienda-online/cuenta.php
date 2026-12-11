<?php
// =========================================================
// Mi cuenta: los pedidos del cliente que ha entrado.
// =========================================================
require __DIR__ . '/inc/funciones.php';

$u = exigir_login();

// WHERE usuario_id = ? → cada cliente ve SOLO sus pedidos
$consulta = db()->prepare(
    'SELECT p.*, (SELECT SUM(cantidad) FROM pedido_lineas WHERE pedido_id = p.id) AS unidades
       FROM pedidos p
      WHERE p.usuario_id = ?
      ORDER BY p.creado DESC'
);
$consulta->execute([$u['id']]);
$pedidos = $consulta->fetchAll();

$titulo = 'Mi cuenta';
$activo = 'cuenta';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <h1 class="fs-4xl fw-bold mb-1">Hola, <?= e(strtok($u['nombre'], ' ')) ?> 👋</h1>
  <p class="fg-2 mb-8"><?= e($u['email']) ?></p>

  <h2 class="fs-2xl fw-bold mb-4">Mis pedidos</h2>
  <?php if (!$pedidos): ?>
    <div class="text-center py-12 bg-2 rounded-7">
      <p class="fs-lg fw-semibold mb-1">Aún no has hecho ningún pedido</p>
      <p class="fg-2 mb-4">Cuando compres algo, lo verás aquí.</p>
      <a class="btn-solid theme-primary" href="catalogo.php">Ir al catálogo</a>
    </div>
  <?php else: ?>
    <div class="table-responsive" tabindex="0" role="region" aria-label="Mis pedidos">
      <table class="table align-middle">
        <thead>
          <tr>
            <th scope="col">Pedido</th>
            <th scope="col">Fecha</th>
            <th scope="col">Estado</th>
            <th scope="col" class="text-end">Artículos</th>
            <th scope="col" class="text-end">Total</th>
            <th scope="col"><span class="visually-hidden">Ver</span></th>
          </tr>
        </thead>
        <tbody class="font-tabular-nums">
          <?php foreach ($pedidos as $p): ?>
            <tr>
              <th scope="row">n.º <?= (int) $p['id'] ?></th>
              <td><?= fecha($p['creado']) ?></td>
              <td><?= estado_pedido($p['estado']) ?></td>
              <td class="text-end"><?= (int) $p['unidades'] ?></td>
              <td class="text-end fw-semibold"><?= euros((int) $p['total_cent']) ?></td>
              <td class="text-end"><a class="btn-outline theme-secondary btn-sm" href="pedido.php?id=<?= (int) $p['id'] ?>">Ver<span class="visually-hidden"> el pedido <?= (int) $p['id'] ?></span></a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
