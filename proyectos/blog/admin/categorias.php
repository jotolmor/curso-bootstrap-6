<?php
/** Categorías: crear, renombrar y borrar. */
require __DIR__ . '/../inc/app.php';
exigir_login();

$errores = [];
$editando = null;   // categoría que se está editando (si hay ?editar=ID)
$form = ['nombre' => '', 'descripcion' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $id = (int) ($_POST['id'] ?? 0);

    if (($_POST['accion'] ?? '') === 'borrar') {
        consulta('DELETE FROM categorias WHERE id = :id', ['id' => $id]);
        flash('success', 'Categoría borrada. Sus entradas se han quedado sin categoría.');
        redirigir('categorias.php');
    }

    $form['nombre'] = trim((string) ($_POST['nombre'] ?? ''));
    $form['descripcion'] = trim((string) ($_POST['descripcion'] ?? ''));
    $slug = crear_slug($form['nombre']);

    if (mb_strlen($form['nombre']) < 2 || mb_strlen($form['nombre']) > 60) {
        $errores['nombre'] = 'El nombre debe tener entre 2 y 60 caracteres.';
    } elseif (consulta('SELECT 1 FROM categorias WHERE slug = :slug AND id <> :id', ['slug' => $slug, 'id' => $id])->fetch()) {
        $errores['nombre'] = 'Ya hay una categoría con ese nombre.';
    }
    if (mb_strlen($form['descripcion']) > 255) {
        $errores['descripcion'] = 'La descripción no puede pasar de 255 caracteres.';
    }

    if (!$errores) {
        $datos = ['nombre' => $form['nombre'], 'slug' => $slug, 'descripcion' => $form['descripcion']];
        if ($id) {
            consulta('UPDATE categorias SET nombre = :nombre, slug = :slug, descripcion = :descripcion WHERE id = :id', $datos + ['id' => $id]);
            flash('success', 'Categoría «' . $form['nombre'] . '» actualizada.');
        } else {
            consulta('INSERT INTO categorias (nombre, slug, descripcion) VALUES (:nombre, :slug, :descripcion)', $datos);
            flash('success', 'Categoría «' . $form['nombre'] . '» creada.');
        }
        redirigir('categorias.php');
    }
    $editando = $id ? ['id' => $id] : null;
} elseif (isset($_GET['editar'])) {
    $editando = consulta('SELECT * FROM categorias WHERE id = :id', ['id' => (int) $_GET['editar']])->fetch() ?: null;
    if ($editando) {
        $form = ['nombre' => $editando['nombre'], 'descripcion' => $editando['descripcion']];
    }
}

$categorias = consulta(
    'SELECT c.*, COUNT(p.id) AS total
       FROM categorias c LEFT JOIN posts p ON p.categoria_id = c.id
      GROUP BY c.id
      ORDER BY c.nombre'
)->fetchAll();

$tituloPagina = 'Categorías';
$activo = 'categorias';
require __DIR__ . '/inc/cabecera.php';

$campo = fn(string $n) => isset($errores[$n]) ? ' is-invalid" aria-invalid="true' : '';
?>

<div>
  <h1 class="fs-3xl fw-bold mb-1">Categorías</h1>
  <p class="fg-2 mb-0">Agrupan las entradas y forman el menú del blog.</p>
</div>

<div class="row g-6 align-items-start">
  <!-- ---------- Lista ---------- -->
  <div class="xl:col-7">
    <section class="card" aria-labelledby="listaCatTitulo">
      <div class="card-header"><h2 class="fs-lg fw-bold mb-0" id="listaCatTitulo">Todas las categorías</h2></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <caption class="visually-hidden">Categorías del blog</caption>
          <thead>
            <tr><th scope="col">Nombre</th><th scope="col">Entradas</th><th scope="col" class="text-end">Acciones</th></tr>
          </thead>
          <tbody>
            <?php foreach ($categorias as $c): ?>
              <tr>
                <td>
                  <strong><?= e($c['nombre']) ?></strong>
                  <div class="fs-sm fg-3"><?= e($c['descripcion']) ?></div>
                </td>
                <td><span class="badge badge-subtle theme-secondary rounded-pill"><?= (int) $c['total'] ?></span></td>
                <td class="text-end text-nowrap">
                  <a class="btn-icon btn-text theme-primary btn-sm" href="categorias.php?editar=<?= (int) $c['id'] ?>" aria-label="Editar «<?= e($c['nombre']) ?>»"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                  <form method="post" class="d-inline">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <input type="hidden" name="accion" value="borrar">
                    <button type="submit" class="btn-icon btn-text theme-danger btn-sm"
                            data-confirmar="Vas a borrar «<?= e($c['nombre']) ?>». Sus <?= (int) $c['total'] ?> entradas no se borran: se quedan sin categoría."
                            aria-label="Borrar «<?= e($c['nombre']) ?>»"><i class="bi bi-trash" aria-hidden="true"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- ---------- Formulario: nueva o editar ---------- -->
  <div class="xl:col-5">
    <section class="card" aria-labelledby="formCatTitulo">
      <div class="card-header"><h2 class="fs-lg fw-bold mb-0" id="formCatTitulo"><?= $editando ? 'Editar categoría' : 'Nueva categoría' ?></h2></div>
      <div class="card-body">
        <form method="post" class="vstack gap-4" data-bs-validate novalidate>
          <?= csrf_campo() ?>
          <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">
          <div class="form-field">
            <label class="form-label" for="nombre">Nombre *</label>
            <input class="form-control<?= $campo('nombre') ?>" id="nombre" name="nombre" value="<?= e($form['nombre']) ?>" minlength="2" maxlength="60" required aria-describedby="nombreError">
            <div class="invalid-feedback" id="nombreError"><?= e($errores['nombre'] ?? 'Escribe un nombre (al menos 2 caracteres).') ?></div>
          </div>
          <div class="form-field">
            <label class="form-label" for="descripcion">Descripción</label>
            <textarea class="form-control<?= $campo('descripcion') ?>" id="descripcion" name="descripcion" rows="3" maxlength="255" aria-describedby="descripcionError"><?= e($form['descripcion']) ?></textarea>
            <div class="invalid-feedback" id="descripcionError"><?= e($errores['descripcion'] ?? 'Máximo 255 caracteres.') ?></div>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn-solid theme-primary"><i class="bi bi-floppy" aria-hidden="true"></i> <?= $editando ? 'Guardar cambios' : 'Crear categoría' ?></button>
            <?php if ($editando): ?>
              <a class="btn-subtle theme-secondary" href="categorias.php">Cancelar</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </section>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
