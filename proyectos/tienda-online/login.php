<?php
// =========================================================
// Entrar en la cuenta.
// =========================================================
require __DIR__ . '/inc/funciones.php';

$volver = url_segura((string) ($_GET['volver'] ?? $_POST['volver'] ?? ''), 'index.php');
$email  = '';
$error  = '';

if (usuario()) {
    redirigir($volver);
}

if (es_post()) {
    csrf_comprobar();
    $email = trim((string) ($_POST['email'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    $consulta = db()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    $fila = $consulta->fetch();

    // password_verify compara con el hash guardado.
    // El mensaje de error es el MISMO si falla el email o la
    // contraseña: así no damos pistas de qué emails existen.
    if ($fila && password_verify($clave, $fila['password_hash'])) {
        iniciar_sesion($fila);
        flash('success', '¡Hola, ' . strtok($fila['nombre'], ' ') . '!');
        redirigir($volver);
    }
    $error = 'El email o la contraseña no son correctos.';
}

$titulo = 'Entrar';
$activo = 'login';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container py-12">
  <div class="mx-auto caja-estrecha">
    <h1 class="fs-3xl fw-bold mb-2">Entra en tu cuenta</h1>
    <p class="fg-2 mb-6">¿Primera vez? <a href="registro.php<?= $volver !== 'index.php' ? '?volver=' . urlencode($volver) : '' ?>">Crea una cuenta</a> en un minuto.</p>

    <?php if ($error): ?>
      <div class="alert theme-danger" role="alert"><p class="mb-0"><?= e($error) ?></p></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="vstack gap-4" data-bs-validate novalidate>
      <?= csrf_campo() ?>
      <input type="hidden" name="volver" value="<?= e($volver) ?>">
      <div class="form-field">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required aria-describedby="emailError">
        <div class="invalid-feedback" id="emailError">Escribe tu email.</div>
      </div>
      <div class="form-field">
        <label class="form-label" for="clave">Contraseña</label>
        <input type="password" class="form-control" id="clave" name="clave" autocomplete="current-password" required aria-describedby="claveError">
        <div class="invalid-feedback" id="claveError">Escribe tu contraseña.</div>
      </div>
      <button type="submit" class="btn-solid theme-primary btn-lg w-100">Entrar</button>
    </form>

    <div class="nota-demo mt-6 p-4 rounded-7 bg-2 fs-sm">
      <p class="fw-semibold mb-1"><i class="bi bi-info-circle" aria-hidden="true"></i> Cuentas de prueba</p>
      <p class="mb-0 fg-2">Cliente: <code>lucia@ejemplo.test</code> / <code>cliente1234</code><br>
      Admin: <code>admin@hojayraiz.test</code> / <code>admin1234</code></p>
    </div>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
