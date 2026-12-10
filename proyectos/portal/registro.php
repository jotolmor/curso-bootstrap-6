<?php
// =============================================================
// REGISTRO: crear una cuenta nueva.
// La contraseña se guarda con password_hash(): un "resumen" de un
// solo sentido. Para comprobarla después se usa password_verify().
// =============================================================
require __DIR__ . '/includes/arranque.php';

if (usuario_actual()) {                 // ya tiene sesión: al área privada
    redirigir('area/index.php');
}

$errores = [];
$datos = ['nombre' => '', 'email' => ''];

if (es_post()) {
    comprobar_csrf();

    $datos['nombre'] = campo('nombre');
    $datos['email']  = mb_strtolower(campo('email'));
    $clave   = $_POST['clave'] ?? '';
    $repetir = $_POST['repetir'] ?? '';

    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 80) {
        $errores['nombre'] = 'Escribe tu nombre (de 2 a 80 letras).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 190) {
        $errores['email'] = 'Ese correo no parece válido.';
    } elseif (consultar_uno('SELECT id FROM usuarios WHERE email = ?', [$datos['email']])) {
        $errores['email'] = 'Ya hay una cuenta con ese correo. ¿Quieres entrar?';
    }
    if (!is_string($clave) || mb_strlen($clave) < 8) {
        $errores['clave'] = 'La contraseña necesita al menos 8 caracteres.';
    } elseif (strlen($clave) > 72) {
        // password_hash (bcrypt) solo usa los 72 primeros bytes.
        $errores['clave'] = 'La contraseña es demasiado larga (máximo 72 caracteres).';
    }
    if ($clave !== $repetir) {
        $errores['repetir'] = 'Las dos contraseñas no coinciden.';
    }

    if (!$errores) {
        ejecutar(
            'INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)',
            [$datos['nombre'], $datos['email'], password_hash($clave, PASSWORD_DEFAULT)]
        );
        iniciar_sesion((int) bd()->lastInsertId());
        avisar('¡Bienvenida/o, ' . $datos['nombre'] . '! Tu cuenta está lista.');
        redirigir('area/index.php');
    }
}

$titulo = 'Crear cuenta';
$migas = [['Crear cuenta']];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="row justify-content-center">
          <div class="md:col-8 lg:col-5">
            <div class="card">
              <div class="card-body p-6">
                <h1 class="fs-3xl fw-bold mb-2" id="titulo-pagina">Crear cuenta</h1>
                <p class="fg-2 mb-6">Con tu cuenta verás tus mensajes y podrás pedir presupuestos más rápido.</p>

                <form class="vstack gap-5" method="post" action="<?= e(url('registro.php')) ?>" data-bs-validate novalidate>
                  <?= campo_csrf() ?>
                  <div class="form-field">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input <?= estado_campo($errores, 'nombre') ?> id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" autocomplete="name" minlength="2" maxlength="80" required>
                    <?= error_campo($errores, 'nombre', 'Escribe tu nombre.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input <?= estado_campo($errores, 'email') ?> type="email" id="email" name="email" value="<?= e($datos['email']) ?>" autocomplete="email" maxlength="190" required>
                    <?= error_campo($errores, 'email', 'Escribe un correo válido.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="clave">Contraseña</label>
                    <input <?= estado_campo($errores, 'clave') ?> type="password" id="clave" name="clave" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <small class="form-text">Mínimo 8 caracteres. Mejor una frase que una palabra.</small>
                    <?= error_campo($errores, 'clave', 'Mínimo 8 caracteres.') ?>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="repetir">Repite la contraseña</label>
                    <input <?= estado_campo($errores, 'repetir') ?> type="password" id="repetir" name="repetir" autocomplete="new-password" minlength="8" maxlength="72" required data-igual-que="clave">
                    <?= error_campo($errores, 'repetir', 'Las dos contraseñas no coinciden.') ?>
                  </div>
                  <button class="btn-solid theme-primary btn-lg w-100" type="submit">Crear cuenta</button>
                </form>

                <p class="text-center fg-2 mt-6 mb-0">¿Ya tienes cuenta? <a href="<?= e(url('entrar.php')) ?>">Entra</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
