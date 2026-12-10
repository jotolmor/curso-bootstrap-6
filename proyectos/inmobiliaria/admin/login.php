<?php
/* =========================================================
   admin/login.php: entrar en el panel.
   La contraseña se comprueba con password_verify() contra la
   huella guardada en la tabla «usuarios».
   ========================================================= */

require __DIR__ . '/../includes/arranque.php';

if (usuarioActual()) {
    redirigir('index.php');
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    $consulta = db()->prepare('SELECT id, nombre, email, clave_hash FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    $usuario = $consulta->fetch();

    if ($usuario && password_verify($clave, $usuario['clave_hash'])) {
        session_regenerate_id(true); // sesión nueva al entrar: evita que te «roben» la anterior
        $_SESSION['usuario'] = ['id' => $usuario['id'], 'nombre' => $usuario['nombre'], 'email' => $usuario['email']];
        flash('success', 'Hola, ' . $usuario['nombre'] . '. ¡Bienvenido al panel!');
        redirigir('index.php');
    }

    sleep(1); // frena a quien prueba contraseñas a lo loco
    $error = 'El email o la contraseña no son correctos.';
}

$titulo = 'Entrar al panel · ' . SITIO_NOMBRE;
require __DIR__ . '/../includes/cabecera.php';
?>

<div class="container py-12">
  <div class="row justify-content-center">
    <div class="sm:col-8 md:col-6 lg:col-4">
      <div class="card shadow">
        <div class="card-body p-6 vstack gap-4">
          <h1 class="fs-2xl fw-bold mb-0 text-center"><i class="bi bi-shield-lock fg-primary" aria-hidden="true"></i> Panel de gestión</h1>
          <?php pintarFlash(); ?>
          <?php if ($error): ?><div class="alert theme-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
          <form method="post" class="vstack gap-4" data-bs-validate novalidate>
            <?= campoCsrf() ?>
            <div class="form-field">
              <label class="form-label" for="email">Email</label>
              <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
              <div class="invalid-feedback">Escribe tu email.</div>
            </div>
            <div class="form-field">
              <label class="form-label" for="clave">Contraseña</label>
              <input class="form-control" type="password" id="clave" name="clave" autocomplete="current-password" required>
              <div class="invalid-feedback">Escribe tu contraseña.</div>
            </div>
            <button class="btn-solid theme-primary btn-lg" type="submit">Entrar</button>
          </form>
          <p class="fs-sm fg-3 mb-0 text-center">Datos de prueba: <code>admin@llaveazul.test</code> / <code>admin1234</code></p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/pie.php'; ?>
