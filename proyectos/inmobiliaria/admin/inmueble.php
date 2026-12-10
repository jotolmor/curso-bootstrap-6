<?php
/* =========================================================
   admin/inmueble.php: dar de alta un inmueble nuevo
   (sin ?id) o editar uno que ya existe (?id=N).
   ========================================================= */

require __DIR__ . '/../includes/arranque.php';
exigirLogin();

$id = (int) ($_GET['id'] ?? 0);
$editando = $id > 0;

if ($editando) {
    $inmueble = inmueble($id, false);
    if (!$inmueble) {
        flash('warning', 'Ese inmueble no existe.');
        redirigir('index.php');
    }
    $fotos = fotosDe($id);
} else {
    // Valores iniciales de un inmueble nuevo
    $siguiente = (int) db()->query('SELECT COALESCE(MAX(id), 0) + 1 FROM inmuebles')->fetchColumn();
    $inmueble = [
        'referencia' => 'LA-' . (1000 + $siguiente), 'titulo' => '', 'descripcion' => '',
        'operacion' => 'venta', 'tipo' => 'piso', 'zona_id' => '', 'direccion' => '',
        'precio' => '', 'superficie' => '', 'habitaciones' => 2, 'banos' => 1, 'energia' => '',
        'ascensor' => 0, 'garaje' => 0, 'terraza' => 0, 'piscina' => 0, 'destacado' => 0, 'publicado' => 1,
    ];
    $fotos = [];
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    [$datos, $errores] = validarInmueble($_POST);

    if (!$errores) {
        $columnas = array_keys($datos);
        $pdo = db();
        $pdo->beginTransaction();
        try {
            if ($editando) {
                // UPDATE inmuebles SET referencia = :referencia, titulo = :titulo, ... WHERE id = :id
                $sets = implode(', ', array_map(fn($c) => "$c = :$c", $columnas));
                $pdo->prepare("UPDATE inmuebles SET $sets WHERE id = :id")->execute($datos + ['id' => $id]);
            } else {
                // INSERT INTO inmuebles (referencia, titulo, ...) VALUES (:referencia, :titulo, ...)
                $lista = implode(', ', $columnas);
                $marcas = implode(', ', array_map(fn($c) => ":$c", $columnas));
                $pdo->prepare("INSERT INTO inmuebles ($lista) VALUES ($marcas)")->execute($datos);
                $id = (int) $pdo->lastInsertId();
            }

            // Fotos marcadas para borrar (solo si son de este inmueble)
            $aBorrar = [];
            foreach ((array) ($_POST['borrar_fotos'] ?? []) as $fotoId) {
                $consulta = $pdo->prepare('SELECT ruta FROM fotos WHERE id = ? AND inmueble_id = ?');
                $consulta->execute([(int) $fotoId, $id]);
                if ($ruta = $consulta->fetchColumn()) {
                    $pdo->prepare('DELETE FROM fotos WHERE id = ?')->execute([(int) $fotoId]);
                    $aBorrar[] = $ruta;
                }
            }

            // Fotos nuevas
            [$subidas, $avisos] = subirFotos($_FILES['fotos'] ?? []);
            $orden = (int) $pdo->query('SELECT COALESCE(MAX(orden), 0) FROM fotos WHERE inmueble_id = ' . $id)->fetchColumn();
            $insertar = $pdo->prepare('INSERT INTO fotos (inmueble_id, ruta, alt, orden) VALUES (?, ?, ?, ?)');
            foreach ($subidas as $nombre) {
                $insertar->execute([$id, $nombre, mb_substr($datos['titulo'], 0, 150), ++$orden]);
            }

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            foreach ($subidas ?? [] as $nombre) {
                borrarArchivoFoto($nombre);
            }
            if ($ex->getCode() === '23000') {
                $errores['referencia'] = 'Ya hay otro inmueble con esa referencia.';
            } else {
                throw $ex;
            }
        }

        if (!$errores) {
            foreach ($aBorrar as $ruta) {
                borrarArchivoFoto($ruta);
            }
            foreach ($avisos as $aviso) {
                flash('warning', $aviso);
            }
            flash('success', $editando ? 'Cambios guardados.' : 'Inmueble creado.');
            redirigir('inmueble.php?id=' . $id);
        }
    }

    // Si hay errores, el formulario vuelve a salir con lo que se escribió
    $inmueble = array_merge($inmueble, $datos);
}

$zonas = zonas();
$titulo = ($editando ? 'Editar inmueble' : 'Nuevo inmueble') . ' · Panel · ' . SITIO_NOMBRE;
$activa = $editando ? 'panel' : 'nuevo';
require __DIR__ . '/../includes/cabecera.php';

$v = fn(string $campo) => e($inmueble[$campo] ?? '');
$error = fn(string $campo) => isset($errores[$campo])
    ? '<div class="invalid-feedback" id="' . $campo . 'Error">' . e($errores[$campo]) . '</div>' : '';
$clase = fn(string $campo) => 'form-control' . claseCampo($errores, $campo);
$marcado = fn(string $campo) => !empty($inmueble[$campo]) ? ' checked' : '';
?>

<div class="container py-8">
  <a class="btn-text theme-secondary mb-4" href="index.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a la lista</a>
  <h1 class="fs-3xl fw-bold mb-6"><?= $editando ? 'Editar «' . $v('titulo') . '»' : 'Nuevo inmueble' ?></h1>

  <?php pintarFlash(); ?>
  <?php if ($errores): ?>
    <div class="alert theme-danger" role="alert">No se ha guardado: revisa los campos marcados en rojo.</div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="row g-8">
    <?= campoCsrf() ?>

    <div class="lg:col-8 vstack gap-8">
      <fieldset class="row g-4">
        <legend class="fs-xl fw-bold">1. Lo básico</legend>
        <div class="md:col-8 form-field">
          <label class="form-label" for="titulo">Título del anuncio *</label>
          <input class="<?= $clase('titulo') ?>" id="titulo" name="titulo" value="<?= $v('titulo') ?>" required maxlength="150" aria-describedby="tituloError">
          <?= $error('titulo') ?>
        </div>
        <div class="md:col-4 form-field">
          <label class="form-label" for="referencia">Referencia *</label>
          <input class="<?= $clase('referencia') ?>" id="referencia" name="referencia" value="<?= $v('referencia') ?>" required maxlength="20" pattern="[A-Za-z0-9\-]{3,20}" aria-describedby="referenciaError">
          <?= $error('referencia') ?>
        </div>
        <div class="md:col-4 form-field">
          <label class="form-label" for="operacion">Operación *</label>
          <select class="<?= $clase('operacion') ?>" id="operacion" name="operacion" required>
            <?php foreach (OPERACIONES as $valor => $texto): ?>
              <option value="<?= e($valor) ?>"<?= $inmueble['operacion'] === $valor ? ' selected' : '' ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $error('operacion') ?>
        </div>
        <div class="md:col-4 form-field">
          <label class="form-label" for="tipo">Tipo *</label>
          <select class="<?= $clase('tipo') ?>" id="tipo" name="tipo" required>
            <?php foreach (TIPOS as $valor => $texto): ?>
              <option value="<?= e($valor) ?>"<?= $inmueble['tipo'] === $valor ? ' selected' : '' ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $error('tipo') ?>
        </div>
        <div class="md:col-4 form-field">
          <label class="form-label" for="zona_id">Zona *</label>
          <select class="<?= $clase('zona_id') ?>" id="zona_id" name="zona_id" required aria-describedby="zona_idError">
            <option value="">Elige…</option>
            <?php foreach ($zonas as $zona): ?>
              <option value="<?= (int) $zona['id'] ?>"<?= (string) $inmueble['zona_id'] === (string) $zona['id'] ? ' selected' : '' ?>><?= e($zona['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $error('zona_id') ?>
        </div>
        <div class="col-12 form-field">
          <label class="form-label" for="direccion">Dirección *</label>
          <input class="<?= $clase('direccion') ?>" id="direccion" name="direccion" value="<?= $v('direccion') ?>" required maxlength="150" aria-describedby="direccionError">
          <?= $error('direccion') ?>
        </div>
        <div class="col-12 form-field">
          <label class="form-label" for="descripcion">Descripción *</label>
          <textarea class="<?= $clase('descripcion') ?>" id="descripcion" name="descripcion" rows="6" required minlength="20" aria-describedby="descripcionAyuda descripcionError"><?= $v('descripcion') ?></textarea>
          <small class="form-text" id="descripcionAyuda">Cada salto de línea será un párrafo en la ficha.</small>
          <?= $error('descripcion') ?>
        </div>
      </fieldset>

      <fieldset class="row g-4">
        <legend class="fs-xl fw-bold">2. Precio y medidas</legend>
        <div class="sm:col-6 md:col-4 form-field">
          <label class="form-label" for="precio">Precio (€) *</label>
          <input class="<?= $clase('precio') ?>" type="number" id="precio" name="precio" value="<?= $v('precio') ?>" required min="1" step="1" inputmode="numeric" aria-describedby="precioAyuda precioError">
          <small class="form-text" id="precioAyuda">En alquiler, el precio al mes.</small>
          <?= $error('precio') ?>
        </div>
        <div class="sm:col-6 md:col-2 form-field">
          <label class="form-label" for="superficie">m² *</label>
          <input class="<?= $clase('superficie') ?>" type="number" id="superficie" name="superficie" value="<?= $v('superficie') ?>" required min="1" inputmode="numeric" aria-describedby="superficieError">
          <?= $error('superficie') ?>
        </div>
        <div class="col-4 md:col-2 form-field">
          <label class="form-label" for="habitaciones">Habitac.</label>
          <input class="<?= $clase('habitaciones') ?>" type="number" id="habitaciones" name="habitaciones" value="<?= $v('habitaciones') ?>" required min="0" max="50" inputmode="numeric" aria-describedby="habitacionesError">
          <?= $error('habitaciones') ?>
        </div>
        <div class="col-4 md:col-2 form-field">
          <label class="form-label" for="banos">Baños</label>
          <input class="<?= $clase('banos') ?>" type="number" id="banos" name="banos" value="<?= $v('banos') ?>" required min="0" max="50" inputmode="numeric" aria-describedby="banosError">
          <?= $error('banos') ?>
        </div>
        <div class="col-4 md:col-2 form-field">
          <label class="form-label" for="energia">Energía</label>
          <select class="form-control" id="energia" name="energia">
            <option value="">—</option>
            <?php foreach (CERTIFICADOS as $letra): ?>
              <option<?= $inmueble['energia'] === $letra ? ' selected' : '' ?>><?= $letra ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </fieldset>

      <fieldset>
        <legend class="fs-xl fw-bold">3. Equipamiento</legend>
        <div class="row row-cols-2 md:row-cols-4 g-3">
          <?php foreach (['ascensor' => 'Ascensor', 'garaje' => 'Garaje', 'terraza' => 'Terraza', 'piscina' => 'Piscina'] as $campo => $texto): ?>
            <div class="col form-field">
              <input type="checkbox" class="check" id="<?= $campo ?>" name="<?= $campo ?>" value="1"<?= $marcado($campo) ?>>
              <label for="<?= $campo ?>"><?= $texto ?></label>
            </div>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <fieldset class="vstack gap-4">
        <legend class="fs-xl fw-bold">4. Fotos</legend>
        <?php if ($fotos): ?>
          <div class="row row-cols-2 sm:row-cols-3 md:row-cols-4 g-3">
            <?php foreach ($fotos as $foto): ?>
              <div class="col">
                <img class="w-100 h-auto ratio-4x3 object-fit-cover rounded-3" src="<?= e(urlFoto($foto['ruta'])) ?>" width="300" height="225" alt="<?= e($foto['alt']) ?>" loading="lazy">
                <div class="form-field mt-2">
                  <input type="checkbox" class="check" id="borrarFoto<?= (int) $foto['id'] ?>" name="borrar_fotos[]" value="<?= (int) $foto['id'] ?>">
                  <label for="borrarFoto<?= (int) $foto['id'] ?>" class="fs-sm">Quitar esta foto</label>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <div class="form-field">
          <label class="form-label" for="fotosNuevas">Añadir fotos</label>
          <input class="form-control" type="file" id="fotosNuevas" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="fotosAyuda">
          <small class="form-text" id="fotosAyuda">JPG, PNG o WebP de hasta <?= MAX_FOTO_BYTES / 1024 / 1024 ?> MB cada una. Puedes elegir varias a la vez. La primera foto es la portada.</small>
        </div>
        <div class="d-flex flex-wrap gap-2" id="fotosPrevia" aria-live="polite"></div>
      </fieldset>
    </div>

    <!-- Columna lateral: publicar -->
    <div class="lg:col-4">
      <div class="card lg:sticky-top" style="top: 5.5rem">
        <div class="card-body vstack gap-4">
          <h2 class="fs-lg fw-bold mb-0">Publicación</h2>
          <div class="form-field">
            <div class="switch">
              <input type="checkbox" id="publicado" name="publicado" value="1" role="switch" switch<?= $marcado('publicado') ?>>
            </div>
            <div class="form-field-content">
              <label for="publicado">Publicado</label>
              <small class="form-text">Si lo apagas, solo se ve en el panel.</small>
            </div>
          </div>
          <div class="form-field">
            <div class="switch">
              <input type="checkbox" id="destacado" name="destacado" value="1" role="switch" switch<?= $marcado('destacado') ?>>
            </div>
            <div class="form-field-content">
              <label for="destacado">Destacado</label>
              <small class="form-text">Sale en la portada.</small>
            </div>
          </div>
          <button class="btn-solid theme-primary btn-lg" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> <?= $editando ? 'Guardar cambios' : 'Crear inmueble' ?></button>
          <?php if ($editando && $inmueble['publicado']): ?>
            <a class="btn-outline theme-secondary" href="../inmueble.php?id=<?= $id ?>" target="_blank">Ver en la web <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../includes/pie.php'; ?>
