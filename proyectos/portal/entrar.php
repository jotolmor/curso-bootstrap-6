<?php
// =============================================================
// ENTRAR (login): comprueba correo y contraseña.
// =============================================================
require __DIR__ . '/includes/arranque.php';

if (usuario_actual()) {
    redirigir('area/index.php');
}

const MAX_INTENTOS = 5;      // fallos seguidos permitidos…
const ESPERA = 60;           // …antes de esperar estos segundos

$error = '';
$email = '';

if (es_post()) {
    comprobar_csrf();

    $email = mb_strtolower(campo('email'));
    $clave = $_POST['clave'] ?? '';
    $intentos = $_SESSION['intentos'] ?? ['fallos' => 0, 'hasta' => 0];

    // Freno sencillo contra quien prueba contraseñas sin parar.
    // (En una web real conviene contarlo también por IP en la base de datos.)
    if ($intentos['hasta'] > time()) {
        $error = 'Demasiados intentos. Espera ' . ($intentos['hasta'] - time()) . ' segundos y prueba otra vez.';
    } else {
        $usuario = consultar_uno('SELECT id, password_hash FROM usuarios WHERE email = ?', [$email]);

        // Mismo mensaje si el correo no existe o si la contraseña está mal:
        // así nadie puede averiguar qué correos están registrados.
        if ($usuario && is_string($clave) && password_verify($clave, $usuario['password_hash'])) {
            // Si PHP ha mejorado el algoritmo desde que se guardó, actualizamos el hash.
            if (password_needs_rehash($usuario['password_hash'], PASSWORD_DEFAULT)) {
                ejecutar('UPDATE usuarios SET password_hash = ? WHERE id = ?', [password_hash($clave, PASSWORD_DEFAULT), $usuario['id']]);
            }
            unset($_SESSION['intentos']);
            iniciar_sesion((int) $usuario['id']);

            // ¿Venía de una página privada? Lo devolvemos allí.
            // Solo aceptamos rutas de ESTE sitio ("/…", nunca "//otra-web.com").
            $volver = $_SESSION['volver_a'] ?? '';
            unset($_SESSION['volver_a']);
            if (preg_match('~^/(?!/)~', $volver)) {
                header('Location: ' . $volver);
                exit;
            }
            redirigir('area/index.php');
        }

        $intentos['fallos']++;
        if ($intentos['fallos'] >= MAX_INTENTOS) {
            $intentos = ['fallos' => 0, 'hasta' => time() + ESPERA];
        }
        $_SESSION['intentos'] = $intentos;
        $error = 'El correo o la contraseña no son correctos.';
    }
}

$titulo = 'Entrar';
$migas = [['Entrar']];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="row justify-content-center">
          <div class="md:col-8 lg:col-5">
            <div class="card">
              <div class="card-body p-6">
                <h1 class="fs-3xl fw-bold mb-2" id="titulo-pagina">Entrar</h1>
                <p class="fg-2 mb-6">Accede a tu área privada.</p>

<?php if ($error): ?>
                <div class="alert theme-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

                <form class="vstack gap-5" method="post" action="<?= e(url('entrar.php')) ?>" data-bs-validate novalidate>
                  <?= campo_csrf() ?>
                  <div class="form-field">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required aria-describedby="emailError">
                    <div class="invalid-feedback" id="emailError">Escribe tu correo.</div>
                  </div>
                  <div class="form-field">
                    <label class="form-label" for="clave">Contraseña</label>
                    <input class="form-control" type="password" id="clave" name="clave" autocomplete="current-password" required aria-describedby="claveError">
                    <div class="invalid-feedback" id="claveError">Escribe tu contraseña.</div>
                  </div>
                  <button class="btn-solid theme-primary btn-lg w-100" type="submit">Entrar</button>
                </form>

                <p class="text-center fg-2 mt-6 mb-0">¿No tienes cuenta? <a href="<?= e(url('registro.php')) ?>">Créala gratis</a></p>
              </div>
            </div>

            <!-- Solo para el curso: quítalo en una web real. -->
            <div class="alert theme-info mt-5 fs-sm">
              <div>
                <strong>Cuentas de prueba</strong> (vienen en <code>sql/portal.sql</code>):<br>
                admin@example.com / Admin1234<br>
                ana@example.com / Demo1234
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
