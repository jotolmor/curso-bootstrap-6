<?php
// =========================================================
// Panel: lista de productos, ocultar/mostrar y borrar.
// =========================================================
require __DIR__ . '/../inc/funciones.php';
exigir_admin();

if (es_post()) {
    csrf_comprobar();
    $id     = (int) ($_POST['id'] ?? 0);
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'alternar') {
        db()->prepare('UPDATE productos SET activo = 1 - activo WHERE id = ?')->execute([$id]);
        flash('success', 'Visibilidad cambiada.');
    }

    if ($accion === 'borrar') {
        // Si el producto está en algún pedido, NO se puede borrar
        // (los pedidos antiguos lo necesitan): lo ocultamos.
        $consulta = db()->prepare('SELECT COUNT(*) FROM pedido_lineas WHERE producto_id = ?');
        $consulta->execute([$id]);
        if ($consulta->fetchColumn() > 0) {
            db()->prepare('UPDATE productos SET activo = 0 WHERE id = ?')->execute([$id]);
            flash('info', 'Ese producto aparece en pedidos, así que lo hemos ocultado en vez de borrarlo.');
        } else {
            $consulta = db()->prepare('SELECT imagen FROM productos WHERE id = ?');
            $consulta->execute([$id]);
            $imagen = (string) $consulta->fetchColumn();
            db()->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
            // Borramos también su foto si la subimos nosotros
            if ($imagen !== '' && !preg_match('#^https?://#', $imagen)) {
                @unlink(__DIR__ . '/../uploads/productos/' . basename($imagen));
            }
            flash('success', 'Producto borrado.');
        }
    }
    redirigir('productos.php');
}

$productos = db()->query(
    'SELECT p.*, c.nombre AS categoria
       FROM productos p JOIN categorias c ON c.id = p.categoria_id
      ORDER BY p.activo DESC, c.id, p.nombre'
)->fetchAll();

$raiz = '../';
$titulo = 'Productos';
$activo = 'productos';
require __DIR__ . '/../inc/cabecera.php';
?>

<div class="container pt-8">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
    <h1 class="fs-4xl fw-bold mb-0">Productos <span class="fs-lg fg-3 fw-normal">(<?= count($productos) ?>)</span></h1>
    <a class="btn-solid theme-primary" href="producto.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nuevo producto</a>
  </div>

  <div class="table-responsive" tabindex="0" role="region" aria-label="Productos">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th scope="col">Producto</th>
          <th scope="col">Categoría</th>
          <th scope="col" class="text-end">Precio</th>
          <th scope="col" class="text-end">Stock</th>
          <th scope="col">Estado</th>
          <th scope="col" class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody class="font-tabular-nums">
        <?php foreach ($productos as $p): ?>
          <tr<?= $p['activo'] ? '' : ' class="opacity-50"' ?>>
            <td>
              <div class="d-flex align-items-center gap-3">
                <img src="<?= e(imagen_url($p['imagen'], '../')) ?>" class="miniatura-panel rounded-3 object-fit-cover flex-shrink-0" width="48" height="48" alt="">
                <span class="fw-semibold"><?= e($p['nombre']) ?><?= $p['destacado'] ? ' <i class="bi bi-star-fill fg-warning" aria-label="destacado"></i>' : '' ?></span>
              </div>
            </td>
            <td><?= e($p['categoria']) ?></td>
            <td class="text-end"><?= euros((int) $p['precio_cent']) ?></td>
            <td class="text-end<?= $p['stock'] <= 5 ? ' fg-danger fw-bold' : '' ?>"><?= (int) $p['stock'] ?></td>
            <td><?= $p['activo'] ? '<span class="badge badge-subtle theme-success">Visible</span>' : '<span class="badge badge-subtle theme-secondary">Oculto</span>' ?></td>
            <td>
              <div class="d-flex justify-content-end gap-1">
                <a class="btn-subtle theme-secondary btn-sm" href="producto.php?id=<?= (int) $p['id'] ?>"><i class="bi bi-pencil" aria-hidden="true"></i> Editar<span class="visually-hidden"> <?= e($p['nombre']) ?></span></a>
                <form method="post">
                  <?= csrf_campo() ?>
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                  <input type="hidden" name="accion" value="alternar">
                  <button type="submit" class="btn-subtle theme-secondary btn-sm btn-icon" aria-label="<?= $p['activo'] ? 'Ocultar' : 'Mostrar' ?> <?= e($p['nombre']) ?>">
                    <i class="bi <?= $p['activo'] ? 'bi-eye-slash' : 'bi-eye' ?>" aria-hidden="true"></i>
                  </button>
                </form>
                <form method="post" data-confirmar="¿Borrar «<?= e($p['nombre']) ?>»? No se puede deshacer.">
                  <?= csrf_campo() ?>
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                  <input type="hidden" name="accion" value="borrar">
                  <button type="submit" class="btn-subtle theme-danger btn-sm btn-icon" aria-label="Borrar <?= e($p['nombre']) ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../inc/pie.php'; ?>
