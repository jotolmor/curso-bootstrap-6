<?php
// =========================================================
// Panel: pedidos y cambio de estado.
// =========================================================
require __DIR__ . '/../inc/funciones.php';
exigir_admin();

$estados = ['pendiente', 'pagado', 'enviado', 'entregado', 'cancelado'];

if (es_post()) {
    csrf_comprobar();
    $id     = (int) ($_POST['id'] ?? 0);
    $estado = (string) ($_POST['estado'] ?? '');

    if (in_array($estado, $estados, true)) {
        $pdo = db();
        $pdo->beginTransaction();
        $consulta = $pdo->prepare('SELECT estado FROM pedidos WHERE id = ? FOR UPDATE');
        $consulta->execute([$id]);
        $anterior = $consulta->fetchColumn();

        if ($anterior !== false && $anterior !== $estado) {
            // Cancelar devuelve las unidades al stock (y «descancelar» las vuelve a restar)
            if ($estado === 'cancelado' || $anterior === 'cancelado') {
                $signo = $estado === 'cancelado' ? '+' : '-';
                $pdo->prepare(
                    "UPDATE productos pr
                       JOIN pedido_lineas l ON l.producto_id = pr.id
                        SET pr.stock = GREATEST(0, CAST(pr.stock AS SIGNED) $signo l.cantidad)
                      WHERE l.pedido_id = ?"
                )->execute([$id]);
            }
            $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?')->execute([$estado, $id]);
            flash('success', 'Pedido n.º ' . $id . ': ' . $estado . '.');
        }
        $pdo->commit();
    }
    redirigir('pedidos.php' . (isset($_GET['estado']) ? '?estado=' . urlencode((string) $_GET['estado']) : ''));
}

$filtro = (string) ($_GET['estado'] ?? '');
if (!in_array($filtro, $estados, true)) {
    $filtro = '';
}
$consulta = db()->prepare(
    'SELECT p.*, u.nombre AS cliente, u.email
       FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
      WHERE (? = \'\' OR p.estado = ?)
      ORDER BY p.creado DESC'
);
$consulta->execute([$filtro, $filtro]);
$pedidos = $consulta->fetchAll();

$raiz = '../';
$titulo = 'Pedidos';
$activo = 'pedidos';
require __DIR__ . '/../inc/cabecera.php';
?>

<div class="container pt-8">
  <h1 class="fs-4xl fw-bold mb-6">Pedidos</h1>

  <nav class="nav nav-pills mb-6" aria-label="Filtrar por estado">
    <a class="nav-link<?= $filtro === '' ? ' active" aria-current="page' : '' ?>" href="pedidos.php">Todos</a>
    <?php foreach ($estados as $e): ?>
      <a class="nav-link<?= $filtro === $e ? ' active" aria-current="page' : '' ?>" href="pedidos.php?estado=<?= $e ?>"><?= ucfirst($e) ?></a>
    <?php endforeach; ?>
  </nav>

  <div class="table-responsive" tabindex="0" role="region" aria-label="Pedidos">
    <table class="table align-middle">
      <thead>
        <tr>
          <th scope="col">N.º</th>
          <th scope="col">Fecha</th>
          <th scope="col">Cliente</th>
          <th scope="col">Pago</th>
          <th scope="col" class="text-end">Total</th>
          <th scope="col">Estado</th>
        </tr>
      </thead>
      <tbody class="font-tabular-nums">
        <?php foreach ($pedidos as $p): ?>
          <tr>
            <th scope="row"><a href="../pedido.php?id=<?= (int) $p['id'] ?>"><?= (int) $p['id'] ?></a></th>
            <td><?= fecha($p['creado']) ?></td>
            <td><?= e($p['cliente']) ?><br><small class="fg-3"><?= e($p['email']) ?></small></td>
            <td><?= $p['metodo_pago'] === 'tarjeta' ? 'Tarjeta' : 'Transferencia' ?></td>
            <td class="text-end fw-semibold"><?= euros((int) $p['total_cent']) ?></td>
            <td>
              <form method="post" class="d-flex gap-2 align-items-center">
                <?= csrf_campo() ?>
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <label class="visually-hidden" for="estado<?= (int) $p['id'] ?>">Estado del pedido <?= (int) $p['id'] ?></label>
                <select class="form-control form-control-sm w-auto" id="estado<?= (int) $p['id'] ?>" name="estado" data-enviar-al-cambiar>
                  <?php foreach ($estados as $e): ?>
                    <option value="<?= $e ?>" <?= $p['estado'] === $e ? 'selected' : '' ?>><?= ucfirst($e) ?></option>
                  <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn-subtle theme-secondary btn-sm">Guardar</button></noscript>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$pedidos): ?><tr><td colspan="6" class="text-center fg-3 py-6">No hay pedidos con ese estado.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../inc/pie.php'; ?>
