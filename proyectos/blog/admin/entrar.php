<?php
/** Pantalla de acceso al panel. */
require __DIR__ . '/../inc/app.php';

if (usuario_actual()) {
    redirigir('index.php');
}

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();
    $email = trim((string) ($_POST['email'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    $u = consulta('SELECT id, nombre, email, clave_hash FROM usuarios WHERE email = :email', ['email' => $email])->fetch();

    if ($u && password_verify($clave, $u['clave_hash'])) {
        session_regenerate_id(true);           // identificador de sesión nuevo al entrar
        $_SESSION['usuario'] = ['id' => (int) $u['id'], 'nombre' => $u['nombre'], 'email' => $u['email']];
        flash('success', 'Hola, ' . $u['nombre'] . '. Ya estás dentro.');
        redirigir('index.php');
    }

    sleep(1);                                   // frena a quien prueba contraseñas a lo loco
    $error = 'El email o la contraseña no son correctos.';   // no decimos cuál de los dos falla
}

$tituloPagina = 'Entrar';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="row justify-content-center py-8">
  <div class="sm:col-8 md:col-6 xl:col-4">
    <div class="card">
      <div class="card-body p-6">
        <h1 class="fs-2xl fw-bold mb-1">Entrar al panel</h1>
        <p class="fg-2 mb-6">Gestiona las entradas, los comentarios y las categorías del blog.</p>

        <?php if ($error): ?>
          <div class="alert theme-danger align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
            <p><?= e($error) ?></p>
          </div>
        <?php endif; ?>

        <form method="post" class="vstack gap-4" data-bs-validate novalidate>
          <?= csrf_campo() ?>
          <div class="form-field">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus aria-describedby="emailError">
            <div class="invalid-feedback" id="emailError">Escribe tu email.</div>
          </div>
          <div class="form-field">
            <label class="form-label" for="clave">Contraseña</label>
            <input type="password" class="form-control" id="clave" name="clave" autocomplete="current-password" required aria-describedby="claveError">
            <div class="invalid-feedback" id="claveError">Escribe tu contraseña.</div>
          </div>
          <button type="submit" class="btn-solid theme-primary w-100"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</button>
        </form>
      </div>
    </div>
    <p class="fs-sm fg-3 text-center mt-4">Datos de prueba: <code>admin@blog.local</code> / <code>cambiame123</code></p>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
