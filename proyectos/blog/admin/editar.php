<?php
/**
 * Crear o editar una entrada.
 *   editar.php          entrada nueva
 *   editar.php?id=3     editar la entrada 3
 */
require __DIR__ . '/../inc/app.php';
$usuario = exigir_login();

$id = (int) ($_GET['id'] ?? 0);
$vacia = ['titulo' => '', 'slug' => '', 'resumen' => '', 'contenido' => '', 'imagen' => '',
          'categoria_id' => '', 'estado' => 'borrador', 'publicado_en' => null];

if ($id) {
    $post = consulta('SELECT * FROM posts WHERE id = :id', ['id' => $id])->fetch();
    if (!$post) {
        flash('danger', 'Esa entrada no existe.');
        redirigir('index.php');
    }
} else {
    $post = $vacia;
}

$categorias = consulta('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();

    // 1. Recogemos y limpiamos lo que llega del formulario
    foreach (['titulo', 'slug', 'resumen', 'contenido', 'imagen', 'categoria_id', 'estado'] as $campo) {
        $post[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }
    $post['slug'] = crear_slug($post['slug'] !== '' ? $post['slug'] : $post['titulo']);

    // 2. Validamos (aunque el navegador ya lo haya hecho: nunca te fíes del navegador)
    if (mb_strlen($post['titulo']) < 3 || mb_strlen($post['titulo']) > 160) {
        $errores['titulo'] = 'El título debe tener entre 3 y 160 caracteres.';
    }
    if (mb_strlen($post['resumen']) > 300) {
        $errores['resumen'] = 'El resumen no puede pasar de 300 caracteres.';
    }
    if (mb_strlen($post['contenido']) < 10) {
        $errores['contenido'] = 'Escribe el contenido de la entrada (al menos 10 caracteres).';
    }
    if ($post['imagen'] !== '' && !preg_match('#^https?://#i', $post['imagen'])) {
        $errores['imagen'] = 'La imagen debe ser una dirección que empiece por http:// o https://.';
    }
    if ($post['categoria_id'] !== '' && !in_array((int) $post['categoria_id'], array_map('intval', array_column($categorias, 'id')), true)) {
        $errores['categoria_id'] = 'Elige una categoría de la lista.';
    }
    if (!in_array($post['estado'], ['borrador', 'publicado'], true)) {
        $errores['estado'] = 'Elige si es un borrador o está publicada.';
    }

    // 3. El slug no se puede repetir: si ya existe, le añadimos -2, -3...
    $base = $post['slug'];
    for ($n = 2; consulta('SELECT 1 FROM posts WHERE slug = :s AND id <> :id', ['s' => $post['slug'], 'id' => $id])->fetch(); $n++) {
        $post['slug'] = "$base-$n";
    }

    // 4. Guardamos
    if (!$errores) {
        $datos = [
            'titulo'       => $post['titulo'],
            'slug'         => $post['slug'],
            'resumen'      => $post['resumen'],
            'contenido'    => $post['contenido'],
            'imagen'       => $post['imagen'],
            'categoria_id' => $post['categoria_id'] === '' ? null : (int) $post['categoria_id'],
            'estado'       => $post['estado'],
        ];
        // La primera vez que se publica, guardamos la fecha de publicación
        $fechaSql = "CASE WHEN :estado2 = 'publicado' AND publicado_en IS NULL THEN NOW() ELSE publicado_en END";

        if ($id) {
            consulta(
                "UPDATE posts SET titulo = :titulo, slug = :slug, resumen = :resumen, contenido = :contenido,
                        imagen = :imagen, categoria_id = :categoria_id, estado = :estado, publicado_en = $fechaSql
                  WHERE id = :id",
                $datos + ['estado2' => $datos['estado'], 'id' => $id]
            );
            flash('success', 'Cambios guardados en «' . $datos['titulo'] . '».');
        } else {
            consulta(
                "INSERT INTO posts (titulo, slug, resumen, contenido, imagen, categoria_id, estado, autor_id, publicado_en)
                 VALUES (:titulo, :slug, :resumen, :contenido, :imagen, :categoria_id, :estado, :autor,
                         IF(:estado2 = 'publicado', NOW(), NULL))",
                $datos + ['estado2' => $datos['estado'], 'autor' => $usuario['id']]
            );
            $id = (int) db()->lastInsertId();
            flash('success', 'Entrada «' . $datos['titulo'] . '» creada.');
        }
        redirigir('editar.php?id=' . $id);
    }
}

$tituloPagina = $id ? 'Editar entrada' : 'Nueva entrada';
$activo = 'entradas';
require __DIR__ . '/inc/cabecera.php';

$campo = fn(string $n) => isset($errores[$n]) ? ' is-invalid" aria-invalid="true' : '';
?>

<div>
  <nav aria-label="Ruta de la página">
    <ol class="breadcrumb mb-2">
      <li class="breadcrumb-item"><a class="breadcrumb-link" href="index.php">Entradas</a></li>
      <li class="breadcrumb-divider" aria-hidden="true"></li>
      <li class="breadcrumb-item"><span class="breadcrumb-link active" aria-current="page"><?= $id ? 'Editar' : 'Nueva' ?></span></li>
    </ol>
  </nav>
  <div class="d-flex flex-wrap align-items-center gap-3">
    <h1 class="fs-3xl fw-bold mb-0 me-auto"><?= $id ? 'Editar entrada' : 'Nueva entrada' ?></h1>
    <?php if ($id && $post['estado'] === 'publicado'): ?>
      <a class="btn-outline theme-secondary" href="../<?= e(url_post($post['slug'])) ?>"><i class="bi bi-eye" aria-hidden="true"></i> Ver en el blog</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($errores): ?>
  <div class="alert theme-danger align-items-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
    <p>No se ha guardado. Revisa los campos marcados en rojo.</p>
  </div>
<?php endif; ?>

<form method="post" class="row g-6 align-items-start" data-bs-validate novalidate>
  <?= csrf_campo() ?>

  <!-- ---------- Columna principal ---------- -->
  <div class="xl:col-8">
    <div class="card">
      <div class="card-body vstack gap-4">
        <div class="form-field">
          <label class="form-label" for="titulo">Título *</label>
          <input class="form-control form-control-lg<?= $campo('titulo') ?>" id="titulo" name="titulo" value="<?= e($post['titulo']) ?>" minlength="3" maxlength="160" required aria-describedby="tituloError">
          <div class="invalid-feedback" id="tituloError"><?= e($errores['titulo'] ?? 'Escribe un título (al menos 3 caracteres).') ?></div>
        </div>
        <div class="form-field">
          <label class="form-label" for="resumen">Resumen</label>
          <textarea class="form-control<?= $campo('resumen') ?>" id="resumen" name="resumen" rows="2" maxlength="300" aria-describedby="resumenAyuda resumenError"><?= e($post['resumen']) ?></textarea>
          <small class="form-text" id="resumenAyuda">Una o dos frases. Sale en la portada y en los buscadores.</small>
          <div class="invalid-feedback" id="resumenError"><?= e($errores['resumen'] ?? 'Máximo 300 caracteres.') ?></div>
        </div>
        <div class="form-field">
          <label class="form-label" for="contenido">Contenido *</label>
          <textarea class="form-control font-monospace<?= $campo('contenido') ?>" id="contenido" name="contenido" rows="16" minlength="10" required aria-describedby="contenidoAyuda contenidoError"><?= e($post['contenido']) ?></textarea>
          <small class="form-text" id="contenidoAyuda">
            Deja una línea en blanco entre párrafos. <code>## Título</code> crea un subtítulo,
            las líneas que empiezan por <code>- </code> forman una lista, <code>**negrita**</code> y <code>`código`</code>.
          </small>
          <div class="invalid-feedback" id="contenidoError"><?= e($errores['contenido'] ?? 'Escribe el contenido (al menos 10 caracteres).') ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ---------- Columna lateral ---------- -->
  <div class="xl:col-4 vstack gap-6">
    <div class="card">
      <div class="card-header"><h2 class="fs-lg fw-bold mb-0">Publicación</h2></div>
      <div class="card-body vstack gap-3">
        <fieldset class="vstack gap-2">
          <legend class="form-label">Estado</legend>
          <div class="form-field">
            <input type="radio" class="radio" id="estadoBorrador" name="estado" value="borrador"<?= $post['estado'] !== 'publicado' ? ' checked' : '' ?>>
            <div class="form-field-content">
              <label for="estadoBorrador">Borrador</label>
              <small class="form-text">Solo se ve aquí, en el panel.</small>
            </div>
          </div>
          <div class="form-field">
            <input type="radio" class="radio" id="estadoPublicado" name="estado" value="publicado"<?= $post['estado'] === 'publicado' ? ' checked' : '' ?>>
            <div class="form-field-content">
              <label for="estadoPublicado">Publicada</label>
              <small class="form-text">Aparece en el blog<?= $post['publicado_en'] ? ' desde el ' . fecha_es($post['publicado_en']) : '' ?>.</small>
            </div>
          </div>
        </fieldset>
        <button type="submit" class="btn-solid theme-primary w-100"><i class="bi bi-floppy" aria-hidden="true"></i> Guardar</button>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h2 class="fs-lg fw-bold mb-0">Detalles</h2></div>
      <div class="card-body vstack gap-4">
        <div class="form-field">
          <label class="form-label" for="categoria_id">Categoría</label>
          <select class="form-control<?= $campo('categoria_id') ?>" id="categoria_id" name="categoria_id" aria-describedby="categoriaError">
            <option value="">Sin categoría</option>
            <?php foreach ($categorias as $c): ?>
              <option value="<?= (int) $c['id'] ?>"<?= (string) $post['categoria_id'] === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback" id="categoriaError"><?= e($errores['categoria_id'] ?? '') ?></div>
        </div>
        <div class="form-field">
          <label class="form-label" for="slug">Dirección (slug)</label>
          <input class="form-control" id="slug" name="slug" value="<?= e($post['slug']) ?>" maxlength="170" aria-describedby="slugAyuda">
          <small class="form-text" id="slugAyuda">Déjalo vacío y se crea solo a partir del título.</small>
        </div>
        <div class="form-field">
          <label class="form-label" for="imagen">Imagen (URL)</label>
          <input type="url" class="form-control<?= $campo('imagen') ?>" id="imagen" name="imagen" value="<?= e($post['imagen']) ?>" placeholder="https://picsum.photos/seed/mi-entrada/800/500" aria-describedby="imagenAyuda imagenError">
          <small class="form-text" id="imagenAyuda">Una dirección de imagen de 800 × 500 px aprox.</small>
          <div class="invalid-feedback" id="imagenError"><?= e($errores['imagen'] ?? 'Escribe una dirección que empiece por https://') ?></div>
          <?php if ($post['imagen']): ?>
            <img src="<?= e($post['imagen']) ?>" class="w-100 h-auto rounded-3 mt-3" width="800" height="500" alt="Vista previa de la imagen">
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require __DIR__ . '/inc/pie.php'; ?>
