<?php
// =============================================================
// ÁREA PRIVADA · Mi perfil: cambiar el nombre y la contraseña.
// Dos formularios en la misma página: el campo oculto "accion"
// dice cuál se ha enviado.
// =============================================================
require __DIR__ . '/../includes/arranque.php';

$usuario = exigir_sesion();
$errores = [];
$nombre  = $usuario['nombre'];

if (es_post()) {
    comprobar_csrf();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'datos') {
        $nombre = campo('nombre');
        if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 80) {
            $errores['nombre'] = 'Escribe tu nombre (de 2 a 80 letras).';
        } else {
            ejecutar('UPDATE usuarios SET nombre = ? WHERE id = ?', [$nombre, $usuario['id']]);
            avisar('Hemos guardado tu nombre.');
            redirigir('area/perfil.php');
        }
    }

    if ($accion === 'clave') {
        $actual  = $_POST['actual'] ?? '';
        $nueva   = $_POST['nueva'] ?? '';
        $repetir = $_POST['repetir'] ?? '';
        $hash = consultar_uno('SELECT password_hash FROM usuarios WHERE id = ?', [$usuario['id']])['password_hash'];

        if (!is_string($actual) || !password_verify($actual, $hash)) {
            $errores['actual'] = 'La contraseña actual no es correcta.';
        }
        if (!is_string($nueva) || mb_strlen($nueva) < 8 || strlen($nueva) > 72) {
            $errores['nueva'] = 'La nueva contraseña necesita de 8 a 72 caracteres.';
        }
        if ($nueva !== $repetir) {
            $errores['repetir'] = 'Las dos contraseñas no coinciden.';
        }
        if (!$errores) {
            ejecutar('UPDATE usuarios SET password_hash = ? WHERE id = ?', [password_hash($nueva, PASSWORD_DEFAULT), $usuario['id']]);
            session_regenerate_id(true);
            avisar('Contraseña cambiada.');
            redirigir('area/perfil.php');
        }
    }
}

$titulo = 'Mi perfil';
$migas = [['Mi área', 'area/index.php'], ['Mi perfil']];
require __DIR__ . '/../includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <h1 class="fs-4xl fw-bold mb-8" id="titulo-pagina">Mi perfil</h1>
        <div class="row g-6">

          <div class="lg:col-6">
            <div class="card h-100">
              <div class="card-body p-6">
                <h2 class="fs-xl fw-bold mb-5">Tus datos</h2>
                <form class="vstack gap-5" method="post" action="<?= e(url('area/perfil.php')) ?>" data-bs-validate novalidate>
                  <?= campo_csrf() ?>
                  <input type="hidden" name="accion" value="datos">
                  <div class="form-field">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input <?= estado_campo($errores, 'nombre') ?> id="nombre" name="nombre" value="<?= e($nombre) ?>" autocomplete="name" minlength="2" maxlength="80" required>
                    <?= error_campo($errores, 'nombre', 'Escribe tu nombre.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="emailFijo">Correo electrónico</label>
                    <input class="form-control" id="emailFijo" value="<?= e($usuario['email']) ?>" disabled aria-describedby="emailAyuda">
                    <small class="form-text" id="emailAyuda">El correo identifica tu cuenta y no se puede cambiar aquí.</small>
                  </div>
                  <div><button class="btn-solid theme-primary" type="submit">Guardar</button></div>
                </form>
              </div>
            </div>
          </div>

          <div class="lg:col-6">
            <div class="card h-100">
              <div class="card-body p-6">
                <h2 class="fs-xl fw-bold mb-5">Cambiar contraseña</h2>
                <form class="vstack gap-5" method="post" action="<?= e(url('area/perfil.php')) ?>" data-bs-validate novalidate>
                  <?= campo_csrf() ?>
                  <input type="hidden" name="accion" value="clave">
                  <!-- Campo oculto con el correo: ayuda a los gestores de contraseñas. -->
                  <input type="text" name="usuario" value="<?= e($usuario['email']) ?>" autocomplete="username" hidden>
                  <div class="form-field">
                    <label class="form-label" for="actual">Contraseña actual</label>
                    <input <?= estado_campo($errores, 'actual') ?> type="password" id="actual" name="actual" autocomplete="current-password" required>
                    <?= error_campo($errores, 'actual', 'Escribe tu contraseña actual.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="nueva">Nueva contraseña</label>
                    <input <?= estado_campo($errores, 'nueva') ?> type="password" id="nueva" name="nueva" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <?= error_campo($errores, 'nueva', 'Mínimo 8 caracteres.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="repetir">Repite la nueva contraseña</label>
                    <input <?= estado_campo($errores, 'repetir') ?> type="password" id="repetir" name="repetir" autocomplete="new-password" minlength="8" maxlength="72" required data-igual-que="nueva">
                    <?= error_campo($errores, 'repetir', 'Las dos contraseñas no coinciden.') ?>
                  </div>
                  <div><button class="btn-solid theme-primary" type="submit">Cambiar contraseña</button></div>
                </form>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
