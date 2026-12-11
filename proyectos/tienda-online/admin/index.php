<?php
// =========================================================
// Panel de administración: resumen.
// =========================================================
require __DIR__ . '/../inc/funciones.php';
exigir_admin();

$cifras = db()->query(
    "SELECT
       (SELECT COUNT(*) FROM productos WHERE activo = 1)                       AS productos,
       (SELECT COUNT(*) FROM pedidos)                                          AS pedidos,
       (SELECT COUNT(*) FROM pedidos WHERE estado IN ('pendiente','pagado'))   AS por_enviar,
       (SELECT COALESCE(SUM(total_cent), 0) FROM pedidos WHERE estado <> 'cancelado') AS ventas_cent,
       (SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente')                   AS clientes"
)->fetch();

$stockBajo = db()->query(
    'SELECT id, nombre, stock FROM productos WHERE activo = 1 AND stock <= 5 ORDER BY stock, nombre'
)->fetchAll();

$ultimos = db()->query(
    'SELECT p.id, p.estado, p.total_cent, p.creado, u.nombre AS cliente
       FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
      ORDER BY p.creado DESC LIMIT 5'
)->fetchAll();

$raiz = '../';
$titulo = 'Panel';
$activo = 'resumen';
require __DIR__ . '/../inc/cabecera.php';
?>

<div class="container pt-8">
  <h1 class="fs-4xl fw-bold mb-6">Resumen de la tienda</h1>

  <div class="row row-cols-2 lg:row-cols-4 g-4 mb-10">
    <?php foreach ([
        ['Ventas', euros((int) $cifras['ventas_cent']), 'bi-cash-coin'],
        ['Pedidos por enviar', $cifras['por_enviar'], 'bi-box-seam'],
        ['Productos a la venta', $cifras['productos'], 'bi-flower1'],
        ['Clientes', $cifras['clientes'], 'bi-people'],
    ] as [$texto, $valor, $icono]): ?>
      <div class="col">
        <div class="card h-100">
          <div class="card-body">
            <p class="fg-2 fs-sm mb-1"><i class="bi <?= $icono ?>" aria-hidden="true"></i> <?= e($texto) ?></p>
            <p class="fs-3xl fw-bold mb-0 font-tabular-nums"><?= e((string) $valor) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-8">
    <section class="lg:col-7" aria-labelledby="titUltimos">
      <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h2 class="fs-xl fw-bold mb-0" id="titUltimos">Últimos pedidos</h2>
        <a class="btn-text theme-primary btn-sm" href="pedidos.php">Ver todos</a>
      </div>
      <div class="table-responsive" tabindex="0" role="region" aria-labelledby="titUltimos">
        <table class="table align-middle">
          <thead><tr><th scope="col">N.º</th><th scope="col">Cliente</th><th scope="col">Estado</th><th scope="col" class="text-end">Total</th></tr></thead>
          <tbody class="font-tabular-nums">
            <?php foreach ($ultimos as $p): ?>
              <tr>
                <th scope="row"><a href="../pedido.php?id=<?= (int) $p['id'] ?>"><?= (int) $p['id'] ?></a></th>
                <td><?= e($p['cliente']) ?><br><small class="fg-3"><?= fecha($p['creado']) ?></small></td>
                <td><?= estado_pedido($p['estado']) ?></td>
                <td class="text-end"><?= euros((int) $p['total_cent']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$ultimos): ?><tr><td colspan="4" class="text-center fg-3">Todavía no hay pedidos.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="lg:col-5" aria-labelledby="titStock">
      <h2 class="fs-xl fw-bold mb-3" id="titStock"><i class="bi bi-exclamation-triangle fg-warning" aria-hidden="true"></i> Stock bajo (5 o menos)</h2>
      <?php if (!$stockBajo): ?>
        <p class="fg-2">Todo bien surtido. 👍</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($stockBajo as $s): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
              <a href="producto.php?id=<?= (int) $s['id'] ?>"><?= e($s['nombre']) ?></a>
              <span class="badge <?= $s['stock'] < 1 ? 'theme-danger' : 'theme-warning' ?>"><?= (int) $s['stock'] ?> uds.</span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>
</div>

<?php require __DIR__ . '/../inc/pie.php'; ?>
