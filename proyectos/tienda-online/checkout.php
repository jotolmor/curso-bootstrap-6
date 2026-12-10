<?php
// =========================================================
// Tramitar el pedido: datos de envío + pago SIMULADO.
// Guarda el pedido en una TRANSACCIÓN: o se guarda todo
// (pedido, líneas y stock) o no se guarda nada.
// =========================================================
require __DIR__ . '/inc/funciones.php';

$u = exigir_login();
$carrito = carrito_detalle();

if (!$carrito['lineas']) {
    flash('info', 'Tu carrito está vacío.');
    redirigir('carrito.php');
}

// Rellenamos con los datos del último pedido, si lo hay
$consulta = db()->prepare(
    'SELECT nombre, telefono, direccion, cp, ciudad FROM pedidos
      WHERE usuario_id = ? ORDER BY id DESC LIMIT 1'
);
$consulta->execute([$u['id']]);
$datos = ($consulta->fetch() ?: []) + [
    'nombre' => $u['nombre'], 'telefono' => '', 'direccion' => '', 'cp' => '', 'ciudad' => '',
];
$datos += ['notas' => '', 'pago' => 'tarjeta'];
$errores = [];

if (es_post()) {
    csrf_comprobar();
    foreach (['nombre', 'telefono', 'direccion', 'cp', 'ciudad', 'notas', 'pago'] as $campo) {
        $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    // ---- Validación en el servidor ----
    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 100) {
        $errores['nombre'] = 'Escribe tu nombre (al menos 2 letras).';
    }
    if (!preg_match('/^[0-9 +]{9,20}$/', $datos['telefono'])) {
        $errores['telefono'] = 'Son 9 cifras (puedes usar espacios).';
    }
    if (mb_strlen($datos['direccion']) < 5 || mb_strlen($datos['direccion']) > 200) {
        $errores['direccion'] = 'Necesitamos la calle y el número.';
    }
    if (!preg_match('/^[0-9]{5}$/', $datos['cp'])) {
        $errores['cp'] = 'Son 5 cifras.';
    }
    if ($datos['ciudad'] === '' || mb_strlen($datos['ciudad']) > 80) {
        $errores['ciudad'] = 'Escribe tu ciudad.';
    }
    if (mb_strlen($datos['notas']) > 200) {
        $errores['notas'] = 'Como mucho 200 caracteres.';
    }
    if (!in_array($datos['pago'], ['tarjeta', 'transferencia'], true)) {
        $errores['pago'] = 'Elige una forma de pago.';
    }
    if (empty($_POST['condiciones'])) {
        $errores['condiciones'] = 'Tienes que aceptar las condiciones para hacer el pedido.';
    }

    if (!$errores) {
        $pdo = db();
        try {
            $pdo->beginTransaction();

            // 1. Bloqueamos las filas de los productos (FOR UPDATE)
            //    para que dos compras a la vez no vendan el mismo stock.
            $ids = array_column($carrito['lineas'], 'id');
            $huecos = implode(',', array_fill(0, count($ids), '?'));
            $consulta = $pdo->prepare(
                "SELECT id, nombre, precio_cent, stock FROM productos
                  WHERE activo = 1 AND id IN ($huecos) FOR UPDATE"
            );
            $consulta->execute($ids);
            $frescos = array_column($consulta->fetchAll(), null, 'id');

            // 2. Recalculamos con los precios de la base de datos
            $productosCent = 0;
            $lineas = [];
            foreach (carrito() as $id => $cantidad) {
                $p = $frescos[$id] ?? null;
                if (!$p || $p['stock'] < $cantidad) {
                    throw new RuntimeException('Mientras comprabas se ha agotado «' . ($p['nombre'] ?? 'un producto') . '». Revisa tu carrito.');
                }
                $productosCent += $p['precio_cent'] * $cantidad;
                $lineas[] = [$id, $p['nombre'], $p['precio_cent'], $cantidad];
            }
            $envioCent = $productosCent >= ENVIO_GRATIS_DESDE_CENT ? 0 : ENVIO_CENT;

            // 3. Pago SIMULADO: la «tarjeta» siempre se acepta.
            //    En una tienda real aquí redirigirías a la pasarela
            //    del banco (Redsys, Stripe, PayPal…) y marcarías el
            //    pedido como pagado cuando ella te avise.
            $estado = $datos['pago'] === 'tarjeta' ? 'pagado' : 'pendiente';

            // 4. Guardamos el pedido…
            $consulta = $pdo->prepare(
                'INSERT INTO pedidos (usuario_id, estado, nombre, telefono, direccion, cp, ciudad, notas, metodo_pago, envio_cent, total_cent)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $consulta->execute([
                $u['id'], $estado, $datos['nombre'], $datos['telefono'], $datos['direccion'],
                $datos['cp'], $datos['ciudad'], $datos['notas'], $datos['pago'],
                $envioCent, $productosCent + $envioCent,
            ]);
            $pedidoId = (int) $pdo->lastInsertId();

            // 5. …sus líneas, y restamos el stock
            $insertarLinea = $pdo->prepare(
                'INSERT INTO pedido_lineas (pedido_id, producto_id, nombre, precio_cent, cantidad) VALUES (?, ?, ?, ?, ?)'
            );
            $restarStock = $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
            foreach ($lineas as [$id, $nombre, $precio, $cantidad]) {
                $insertarLinea->execute([$pedidoId, $id, $nombre, $precio, $cantidad]);
                $restarStock->execute([$cantidad, $id]);
            }

            $pdo->commit();   // ✅ todo a la vez

            carrito_vaciar();
            flash('success', '¡Gracias! Hemos recibido tu pedido n.º ' . $pedidoId . '.');
            redirigir('pedido.php?id=' . $pedidoId);
        } catch (RuntimeException $ex) {
            $pdo->rollBack();   // ↩️ no se guarda nada
            flash('warning', $ex->getMessage());
            redirigir('carrito.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }
}

function campo(array $errores, string $nombre): array
{
    return isset($errores[$nombre])
        ? [' is-invalid', ' aria-invalid="true" aria-describedby="' . $nombre . 'Error"',
           '<div class="invalid-feedback d-block" id="' . $nombre . 'Error">' . e($errores[$nombre]) . '</div>']
        : ['', '', ''];
}

$titulo = 'Tramitar pedido';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <h1 class="fs-4xl fw-bold mb-2">Tramitar pedido</h1>
  <p class="fg-2 mb-6">Comprando como <strong><?= e($u['email']) ?></strong>. Todos los campos son obligatorios salvo las notas.</p>

  <?php if ($errores): ?>
    <div class="alert theme-danger" role="alert">
      <p class="mb-0">Revisa <?= count($errores) === 1 ? 'el campo marcado' : 'los ' . count($errores) . ' campos marcados' ?>, por favor.</p>
    </div>
  <?php endif; ?>

  <form method="post" action="checkout.php" class="row g-8" novalidate>
    <?= csrf_campo() ?>
    <div class="lg:col-7 vstack gap-8">

      <fieldset class="row g-4">
        <legend class="fs-lg fw-bold">1. Datos de envío</legend>
        <?php [$c, $a, $m] = campo($errores, 'nombre'); ?>
        <div class="md:col-7 form-field">
          <label class="form-label" for="nombre">Nombre y apellidos</label>
          <input class="form-control<?= $c ?>" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" autocomplete="name" required<?= $a ?>>
          <?= $m ?>
        </div>
        <?php [$c, $a, $m] = campo($errores, 'telefono'); ?>
        <div class="md:col-5 form-field">
          <label class="form-label" for="telefono">Teléfono</label>
          <input type="tel" class="form-control<?= $c ?>" id="telefono" name="telefono" value="<?= e($datos['telefono']) ?>" autocomplete="tel" inputmode="tel" required<?= $a ?>>
          <?= $m ?>
        </div>
        <?php [$c, $a, $m] = campo($errores, 'direccion'); ?>
        <div class="col-12 form-field">
          <label class="form-label" for="direccion">Dirección</label>
          <input class="form-control<?= $c ?>" id="direccion" name="direccion" value="<?= e($datos['direccion']) ?>" autocomplete="street-address" required<?= $a ?>>
          <?= $m ?>
        </div>
        <?php [$c, $a, $m] = campo($errores, 'cp'); ?>
        <div class="col-4 form-field">
          <label class="form-label" for="cp">C.P.</label>
          <input class="form-control<?= $c ?>" id="cp" name="cp" value="<?= e($datos['cp']) ?>" autocomplete="postal-code" inputmode="numeric" maxlength="5" required<?= $a ?>>
          <?= $m ?>
        </div>
        <?php [$c, $a, $m] = campo($errores, 'ciudad'); ?>
        <div class="col-8 form-field">
          <label class="form-label" for="ciudad">Ciudad</label>
          <input class="form-control<?= $c ?>" id="ciudad" name="ciudad" value="<?= e($datos['ciudad']) ?>" autocomplete="address-level2" required<?= $a ?>>
          <?= $m ?>
        </div>
        <?php [$c, $a, $m] = campo($errores, 'notas'); ?>
        <div class="col-12 form-field">
          <label class="form-label" for="notas">Notas para el repartidor (opcional)</label>
          <textarea class="form-control<?= $c ?>" id="notas" name="notas" rows="2" maxlength="200" placeholder="Ej.: llamar al timbre 2.º B"<?= $a ?>><?= e($datos['notas']) ?></textarea>
          <?= $m ?>
        </div>
      </fieldset>

      <fieldset class="vstack gap-3">
        <legend class="fs-lg fw-bold">2. Forma de pago</legend>
        <div class="alert theme-warning align-items-center">
          <i class="bi bi-cone-striped" aria-hidden="true"></i>
          <p class="mb-0"><strong>Pago simulado.</strong> Es una tienda de ejemplo: no se cobra nada ni se piden datos de tarjeta.</p>
        </div>
        <div class="form-field">
          <input type="radio" class="radio" id="pagoTarjeta" name="pago" value="tarjeta" <?= $datos['pago'] === 'tarjeta' ? 'checked' : '' ?>>
          <div class="form-field-content">
            <label for="pagoTarjeta">Tarjeta (simulada)</label>
            <small class="form-text">El pedido queda «pagado» al momento.</small>
          </div>
        </div>
        <div class="form-field">
          <input type="radio" class="radio" id="pagoTransferencia" name="pago" value="transferencia" <?= $datos['pago'] === 'transferencia' ? 'checked' : '' ?>>
          <div class="form-field-content">
            <label for="pagoTransferencia">Transferencia bancaria</label>
            <small class="form-text">El pedido queda «pendiente» hasta que el panel lo marque como pagado.</small>
          </div>
        </div>
      </fieldset>

      <?php [$c, $a, $m] = campo($errores, 'condiciones'); ?>
      <div class="form-field">
        <input type="checkbox" class="check<?= $c ?>" id="condiciones" name="condiciones" value="1" required<?= $a ?>>
        <div class="form-field-content">
          <label for="condiciones">He leído y acepto las condiciones de compra</label>
          <?= $m ?>
        </div>
      </div>
    </div>

    <div class="lg:col-5">
      <div class="card mb-4">
        <div class="card-body">
          <h2 class="fs-lg fw-bold">Tu pedido</h2>
          <ul class="list-unstyled vstack gap-2 mb-0 font-tabular-nums">
            <?php foreach ($carrito['lineas'] as $l): ?>
              <li class="d-flex justify-content-between gap-3">
                <span><?= (int) $l['cantidad'] ?> × <?= e($l['nombre']) ?></span>
                <span><?= euros((int) $l['subtotal_cent']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php require __DIR__ . '/inc/resumen.php'; ?>
      <button type="submit" class="btn-solid theme-primary btn-lg w-100 mt-4"><i class="bi bi-lock" aria-hidden="true"></i> Confirmar pedido</button>
      <a class="btn-text theme-secondary w-100 mt-2" href="carrito.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al carrito</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
