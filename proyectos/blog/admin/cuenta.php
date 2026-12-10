<?php
/** Mi cuenta: cambiar el nombre y la contraseña. */
require __DIR__ . '/../inc/app.php';
$usuario = exigir_login();

$errores = [];
$nombre = $usuario['nombre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $actual = (string) ($_POST['clave_actual'] ?? '');
    $nueva  = (string) ($_POST['clave_nueva'] ?? '');
    $repite = (string) ($_POST['clave_repite'] ?? '');

    $hash = consulta('SELECT clave_hash FROM usuarios WHERE id = :id', ['id' => $usuario['id']])->fetchColumn();

    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 60) {
        $errores['nombre'] = 'El nombre debe tener entre 2 y 60 caracteres.';
    }
    if (!password_verify($actual, (string) $hash)) {
        $errores['clave_actual'] = 'La contraseña actual no es correcta.';
    }
    if ($nueva !== '' && mb_strlen($nueva) < 10) {
        $errores['clave_nueva'] = 'La nueva contraseña debe tener al menos 10 caracteres.';
    } elseif ($nueva !== $repite) {
        $errores['clave_repite'] = 'Las dos contraseñas nuevas no coinciden.';
    }

    if (!$errores) {
        consulta('UPDATE usuarios SET nombre = :nombre WHERE id = :id', ['nombre' => $nombre, 'id' => $usuario['id']]);
        if ($nueva !== '') {
            consulta('UPDATE usuarios SET clave_hash = :hash WHERE id = :id',
                ['hash' => password_hash($nueva, PASSWORD_DEFAULT), 'id' => $usuario['id']]);
        }
        $_SESSION['usuario']['nombre'] = $nombre;
        flash('success', $nueva !== '' ? 'Datos y contraseña actualizados.' : 'Datos actualizados.');
        redirigir('cuenta.php');
    }
}

$tituloPagina = 'Mi cuenta';
$activo = 'cuenta';
require __DIR__ . '/inc/cabecera.php';

$campo = fn(string $n) => isset($errores[$n]) ? ' is-invalid" aria-invalid="true' : '';
?>

<div>
  <h1 class="fs-3xl fw-bold mb-1">Mi cuenta</h1>
  <p class="fg-2 mb-0">Entras con <strong><?= e($usuario['email']) ?></strong>.</p>
</div>

<div class="row">
  <div class="lg:col-8 xl:col-6">
    <section class="card">
      <div class="card-body p-6">
        <form method="post" class="vstack gap-4" data-bs-validate novalidate>
          <?= csrf_campo() ?>
          <div class="form-field">
            <label class="form-label" for="nombre">Nombre que firma las entradas *</label>
            <input class="form-control<?= $campo('nombre') ?>" id="nombre" name="nombre" value="<?= e($nombre) ?>" autocomplete="name" minlength="2" maxlength="60" required aria-describedby="nombreError">
            <div class="invalid-feedback" id="nombreError"><?= e($errores['nombre'] ?? 'Escribe tu nombre.') ?></div>
          </div>

          <fieldset class="vstack gap-4">
            <legend class="fs-lg fw-bold mb-0">Cambiar la contraseña</legend>
            <p class="fs-sm fg-2 mb-0">Deja los dos campos de abajo vacíos si no quieres cambiarla.</p>
            <div class="form-field">
              <label class="form-label" for="clave_nueva">Contraseña nueva</label>
              <input type="password" class="form-control<?= $campo('clave_nueva') ?>" id="clave_nueva" name="clave_nueva" minlength="10" autocomplete="new-password" aria-describedby="claveNuevaAyuda claveNuevaError">
              <small class="form-text" id="claveNuevaAyuda">Al menos 10 caracteres. Mejor una frase que una palabra.</small>
              <div class="invalid-feedback" id="claveNuevaError"><?= e($errores['clave_nueva'] ?? 'Al menos 10 caracteres.') ?></div>
            </div>
            <div class="form-field">
              <label class="form-label" for="clave_repite">Repite la contraseña nueva</label>
              <input type="password" class="form-control<?= $campo('clave_repite') ?>" id="clave_repite" name="clave_repite" autocomplete="new-password" aria-describedby="claveRepiteError">
              <div class="invalid-feedback" id="claveRepiteError"><?= e($errores['clave_repite'] ?? 'Tiene que coincidir con la de arriba.') ?></div>
            </div>
          </fieldset>

          <div class="form-field">
            <label class="form-label" for="clave_actual">Contraseña actual *</label>
            <input type="password" class="form-control<?= $campo('clave_actual') ?>" id="clave_actual" name="clave_actual" autocomplete="current-password" required aria-describedby="claveActualAyuda claveActualError">
            <small class="form-text" id="claveActualAyuda">La pedimos para confirmar que eres tú.</small>
            <div class="invalid-feedback" id="claveActualError"><?= e($errores['clave_actual'] ?? 'Escribe tu contraseña actual.') ?></div>
          </div>

          <div><button type="submit" class="btn-solid theme-primary"><i class="bi bi-floppy" aria-hidden="true"></i> Guardar</button></div>
        </form>
      </div>
    </section>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
