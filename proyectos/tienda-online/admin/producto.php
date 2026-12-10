<?php
// =========================================================
// Panel: crear (producto.php) o editar (producto.php?id=3)
// un producto, con subida de foto.
// =========================================================
require __DIR__ . '/../inc/funciones.php';
exigir_admin();

$id = (int) ($_GET['id'] ?? 0);
$categorias = db()->query('SELECT id, nombre FROM categorias ORDER BY id')->fetchAll();

// Valores por defecto (producto nuevo)
$p = [
    'nombre' => '', 'categoria_id' => $categorias[0]['id'] ?? 0, 'descripcion' => '',
    'precio_cent' => 0, 'precio_antes_cent' => null, 'stock' => 0,
    'imagen' => '', 'destacado' => 0, 'activo' => 1,
];

if ($id) {
    $consulta = db()->prepare('SELECT * FROM productos WHERE id = ?');
    $consulta->execute([$id]);
    $p = $consulta->fetch();
    if (!$p) {
        flash('warning', 'Ese producto no existe.');
        redirigir('productos.php');
    }
}

// Lo que se ve en los campos de precio: 2490 → "24,90"
$form = [
    'precio'       => $p['precio_cent'] ? number_format($p['precio_cent'] / 100, 2, ',', '') : '',
    'precio_antes' => $p['precio_antes_cent'] ? number_format($p['precio_antes_cent'] / 100, 2, ',', '') : '',
];
$errores = [];

if (es_post()) {
    csrf_comprobar();

    $p['nombre']       = trim((string) ($_POST['nombre'] ?? ''));
    $p['categoria_id'] = (int) ($_POST['categoria_id'] ?? 0);
    $p['descripcion']  = trim((string) ($_POST['descripcion'] ?? ''));
    $p['stock']        = (int) ($_POST['stock'] ?? -1);
    $p['destacado']    = empty($_POST['destacado']) ? 0 : 1;
    $p['activo']       = empty($_POST['activo']) ? 0 : 1;
    $form['precio']       = trim((string) ($_POST['precio'] ?? ''));
    $form['precio_antes'] = trim((string) ($_POST['precio_antes'] ?? ''));
    $imagenUrl            = trim((string) ($_POST['imagen_url'] ?? ''));

    if (mb_strlen($p['nombre']) < 2 || mb_strlen($p['nombre']) > 120) {
        $errores['nombre'] = 'De 2 a 120 caracteres.';
    }
    if (!in_array($p['categoria_id'], array_column($categorias, 'id'))) {
        $errores['categoria_id'] = 'Elige una categoría.';
    }
    if ($p['descripcion'] === '') {
        $errores['descripcion'] = 'Escribe una descripción.';
    }
    $precio = a_centimos($form['precio']);
    if ($precio === null || $precio < 1) {
        $errores['precio'] = 'Escribe un precio como 24,90.';
    } else {
        $p['precio_cent'] = $precio;
    }
    if ($form['precio_antes'] === '') {
        $p['precio_antes_cent'] = null;
    } else {
        $antes = a_centimos($form['precio_antes']);
        if ($antes === null || $antes <= ($precio ?? 0)) {
            $errores['precio_antes'] = 'Debe ser mayor que el precio (o déjalo vacío).';
        } else {
            $p['precio_antes_cent'] = $antes;
        }
    }
    if ($p['stock'] < 0 || $p['stock'] > 100000) {
        $errores['stock'] = 'Un número entre 0 y 100 000.';
    }
    if ($imagenUrl !== '' && !filter_var($imagenUrl, FILTER_VALIDATE_URL)) {
        $errores['imagen'] = 'La URL de la foto no es válida.';
    } elseif ($imagenUrl !== '' && !preg_match('#^https?://#', $imagenUrl)) {
        $errores['imagen'] = 'La URL debe empezar por http:// o https://';
    }

    // ---- Subida de la foto (si eligen archivo) ----
    $archivo = $_FILES['foto'] ?? null;
    $nuevaFoto = null;
    if (!$errores && $archivo && $archivo['error'] !== UPLOAD_ERR_NO_FILE) {
        // Nunca te fíes del nombre ni del tipo que manda el navegador:
        // miramos el CONTENIDO real del archivo con finfo.
        $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $tipo  = $archivo['error'] === UPLOAD_ERR_OK
            ? (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name'])
            : '';
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $errores['imagen'] = 'No se pudo subir la foto (¿pesa demasiado?).';
        } elseif ($archivo['size'] > 2 * 1024 * 1024) {
            $errores['imagen'] = 'La foto pesa más de 2 MB.';
        } elseif (!isset($tipos[$tipo])) {
            $errores['imagen'] = 'Solo fotos JPG, PNG o WebP.';
        } else {
            // Nombre aleatorio: nadie puede adivinarlo ni pisar otro
            $nuevaFoto = bin2hex(random_bytes(8)) . '.' . $tipos[$tipo];
            if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../uploads/productos/' . $nuevaFoto)) {
                $errores['imagen'] = 'No se pudo guardar la foto. ¿Tiene permisos de escritura uploads/productos/?';
                $nuevaFoto = null;
            }
        }
    }

    if (!$errores) {
        $fotoAnterior = $p['imagen'];
        if ($nuevaFoto) {
            $p['imagen'] = $nuevaFoto;
        } elseif ($imagenUrl !== '') {
            $p['imagen'] = $imagenUrl;
        }

        $valores = [
            $p['categoria_id'], $p['nombre'], $p['descripcion'], $p['precio_cent'],
            $p['precio_antes_cent'], $p['stock'], $p['imagen'], $p['destacado'], $p['activo'],
        ];
        if ($id) {
            db()->prepare(
                'UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio_cent = ?,
                        precio_antes_cent = ?, stock = ?, imagen = ?, destacado = ?, activo = ?
                  WHERE id = ?'
            )->execute([...$valores, $id]);
            flash('success', 'Cambios guardados en «' . $p['nombre'] . '».');
        } else {
            db()->prepare(
                'INSERT INTO productos (categoria_id, nombre, descripcion, precio_cent, precio_antes_cent, stock, imagen, destacado, activo)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute($valores);
            flash('success', 'Producto «' . $p['nombre'] . '» creado.');
        }

        // Si cambiamos una foto subida por otra, borramos la vieja
        if ($fotoAnterior !== $p['imagen'] && $fotoAnterior !== '' && !preg_match('#^https?://#', $fotoAnterior)) {
            @unlink(__DIR__ . '/../uploads/productos/' . basename($fotoAnterior));
        }
        redirigir('productos.php');
    }

    // Si hubo errores, la foto recién subida sobra
    if ($nuevaFoto) {
        @unlink(__DIR__ . '/../uploads/productos/' . $nuevaFoto);
    }
}

function campo(array $errores, string $nombre): array
{
    return isset($errores[$nombre])
        ? [' is-invalid', ' aria-invalid="true" aria-describedby="' . $nombre . 'Error"',
           '<div class="invalid-feedback d-block" id="' . $nombre . 'Error">' . e($errores[$nombre]) . '</div>']
        : ['', '', ''];
}

$raiz = '../';
$titulo = $id ? 'Editar producto' : 'Nuevo producto';
$activo = 'productos';
require __DIR__ . '/../inc/cabecera.php';
?>

<div class="container pt-8">
  <?= migas(['Productos' => 'productos.php', ($id ? $p['nombre'] : 'Nuevo') => null]) ?>
  <h1 class="fs-4xl fw-bold mt-4 mb-6"><?= e($titulo) ?></h1>

  <?php if ($errores): ?>
    <div class="alert theme-danger" role="alert"><p class="mb-0">Revisa los campos marcados.</p></div>
  <?php endif; ?>

  <!-- enctype multipart: obligatorio para poder subir archivos -->
  <form method="post" enctype="multipart/form-data" class="row g-8" novalidate>
    <?= csrf_campo() ?>
    <div class="lg:col-8 row g-4">
      <?php [$c, $a, $m] = campo($errores, 'nombre'); ?>
      <div class="md:col-8 form-field">
        <label class="form-label" for="nombre">Nombre</label>
        <input class="form-control<?= $c ?>" id="nombre" name="nombre" value="<?= e($p['nombre']) ?>" maxlength="120" required<?= $a ?>>
        <?= $m ?>
      </div>
      <?php [$c, $a, $m] = campo($errores, 'categoria_id'); ?>
      <div class="md:col-4 form-field">
        <label class="form-label" for="categoria_id">Categoría</label>
        <select class="form-control<?= $c ?>" id="categoria_id" name="categoria_id" required<?= $a ?>>
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $cat['id'] === (int) $p['categoria_id'] ? 'selected' : '' ?>><?= e($cat['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <?= $m ?>
      </div>
      <?php [$c, $a, $m] = campo($errores, 'descripcion'); ?>
      <div class="col-12 form-field">
        <label class="form-label" for="descripcion">Descripción</label>
        <textarea class="form-control<?= $c ?>" id="descripcion" name="descripcion" rows="4" required<?= $a ?>><?= e($p['descripcion']) ?></textarea>
        <?= $m ?>
      </div>
      <?php [$c, $a, $m] = campo($errores, 'precio'); ?>
      <div class="md:col-4 form-field">
        <label class="form-label" for="precio">Precio</label>
        <div class="input-group">
          <input class="form-control<?= $c ?>" id="precio" name="precio" value="<?= e($form['precio']) ?>" inputmode="decimal" placeholder="24,90" required<?= $a ?>>
          <span class="input-group-text">€</span>
        </div>
        <?= $m ?>
      </div>
      <?php [$c, $a, $m] = campo($errores, 'precio_antes'); ?>
      <div class="md:col-4 form-field">
        <label class="form-label" for="precio_antes">Precio antes (rebaja)</label>
        <div class="input-group">
          <input class="form-control<?= $c ?>" id="precio_antes" name="precio_antes" value="<?= e($form['precio_antes']) ?>" inputmode="decimal" placeholder="Opcional" aria-describedby="precioAntesAyuda<?= $m ? ' precio_antesError' : '' ?>"<?= $m ? ' aria-invalid="true"' : '' ?>>
          <span class="input-group-text">€</span>
        </div>
        <small class="form-text" id="precioAntesAyuda">Sale tachado junto al precio.</small>
        <?= $m ?>
      </div>
      <?php [$c, $a, $m] = campo($errores, 'stock'); ?>
      <div class="md:col-4 form-field">
        <label class="form-label" for="stock">Stock (unidades)</label>
        <input type="number" class="form-control<?= $c ?>" id="stock" name="stock" value="<?= (int) $p['stock'] ?>" min="0" inputmode="numeric" required<?= $a ?>>
        <?= $m ?>
      </div>
      <div class="col-12 vstack gap-3">
        <div class="form-field">
          <input type="checkbox" class="check" id="destacado" name="destacado" value="1" <?= $p['destacado'] ? 'checked' : '' ?>>
          <label for="destacado">Destacado (sale en la portada)</label>
        </div>
        <div class="form-field">
          <input type="checkbox" class="check" id="activo" name="activo" value="1" <?= $p['activo'] ? 'checked' : '' ?>>
          <label for="activo">Visible en la tienda</label>
        </div>
      </div>
    </div>

    <div class="lg:col-4 vstack gap-4">
      <img id="vistaPrevia" src="<?= e(imagen_url($p['imagen'], '../')) ?>" class="w-100 h-auto ratio-1x1 object-fit-cover rounded-7 border" width="600" height="600" alt="Foto actual del producto">
      <?php [$c, $a, $m] = campo($errores, 'imagen'); ?>
      <div class="form-field">
        <label class="form-label" for="foto">Subir foto</label>
        <input type="file" class="form-control<?= $c ?>" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-vista-previa="#vistaPrevia" aria-describedby="fotoAyuda<?= $m ? ' imagenError' : '' ?>">
        <small class="form-text" id="fotoAyuda">JPG, PNG o WebP, máximo 2 MB. Mejor cuadrada.</small>
        <?= $m ?>
      </div>
      <div class="form-field">
        <label class="form-label" for="imagen_url">…o pega la URL de una foto</label>
        <input type="url" class="form-control" id="imagen_url" name="imagen_url" value="<?= preg_match('#^https?://#', $p['imagen']) ? e($p['imagen']) : '' ?>" placeholder="https://…">
      </div>
      <button type="submit" class="btn-solid theme-primary btn-lg w-100"><i class="bi bi-check-lg" aria-hidden="true"></i> <?= $id ? 'Guardar cambios' : 'Crear producto' ?></button>
      <a class="btn-text theme-secondary w-100" href="productos.php">Cancelar</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../inc/pie.php'; ?>
