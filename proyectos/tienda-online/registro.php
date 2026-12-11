<?php
// =========================================================
// Crear una cuenta de cliente.
// =========================================================
require __DIR__ . '/inc/funciones.php';

$volver  = url_segura((string) ($_GET['volver'] ?? $_POST['volver'] ?? ''), 'index.php');
$datos   = ['nombre' => '', 'email' => ''];
$errores = [];

if (usuario()) {
    redirigir($volver);
}

if (es_post()) {
    csrf_comprobar();
    $datos['nombre'] = trim((string) ($_POST['nombre'] ?? ''));
    $datos['email']  = trim((string) ($_POST['email'] ?? ''));
    $clave           = (string) ($_POST['clave'] ?? '');
    $clave2          = (string) ($_POST['clave2'] ?? '');

    // Validamos SIEMPRE en el servidor, aunque el navegador
    // también valide: el HTML se puede saltar fácilmente.
    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 100) {
        $errores['nombre'] = 'Escribe tu nombre (de 2 a 100 letras).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || strlen($datos['email']) > 190) {
        $errores['email'] = 'Escribe un email como nombre@dominio.es.';
    }
    if (strlen($clave) < 8) {
        $errores['clave'] = 'La contraseña necesita al menos 8 caracteres.';
    } elseif ($clave !== $clave2) {
        $errores['clave2'] = 'Las dos contraseñas no coinciden.';
    }

    if (!$errores) {
        $consulta = db()->prepare('SELECT 1 FROM usuarios WHERE email = ?');
        $consulta->execute([$datos['email']]);
        if ($consulta->fetchColumn()) {
            $errores['email'] = 'Ya hay una cuenta con ese email. ¿Quieres entrar?';
        }
    }

    if (!$errores) {
        $consulta = db()->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)'
        );
        $consulta->execute([
            $datos['nombre'],
            $datos['email'],
            password_hash($clave, PASSWORD_DEFAULT),   // ¡nunca la contraseña tal cual!
        ]);
        iniciar_sesion([
            'id'     => db()->lastInsertId(),
            'nombre' => $datos['nombre'],
            'email'  => $datos['email'],
            'rol'    => 'cliente',
        ]);
        flash('success', 'Cuenta creada. ¡Bienvenida, bienvenido!');
        redirigir($volver);
    }
}

// Pinta las clases y el mensaje de error de un campo
function error_campo(array $errores, string $campo): array
{
    return isset($errores[$campo])
        ? [' is-invalid', '<div class="invalid-feedback d-block" id="' . $campo . 'Error">' . e($errores[$campo]) . '</div>']
        : ['', ''];
}

$titulo = 'Crear cuenta';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container py-12">
  <div class="mx-auto caja-estrecha">
    <h1 class="fs-3xl fw-bold mb-2">Crea tu cuenta</h1>
    <p class="fg-2 mb-6">¿Ya tienes una? <a href="login.php">Entra aquí</a>.</p>

    <form method="post" action="registro.php" class="vstack gap-4" novalidate>
      <?= csrf_campo() ?>
      <input type="hidden" name="volver" value="<?= e($volver) ?>">

      <?php [$cls, $msg] = error_campo($errores, 'nombre'); ?>
      <div class="form-field">
        <label class="form-label" for="nombre">Nombre y apellidos</label>
        <input class="form-control<?= $cls ?>" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" autocomplete="name" minlength="2" maxlength="100" required<?= $msg ? ' aria-describedby="nombreError" aria-invalid="true"' : '' ?>>
        <?= $msg ?>
      </div>

      <?php [$cls, $msg] = error_campo($errores, 'email'); ?>
      <div class="form-field">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control<?= $cls ?>" id="email" name="email" value="<?= e($datos['email']) ?>" autocomplete="email" required<?= $msg ? ' aria-describedby="emailError" aria-invalid="true"' : '' ?>>
        <?= $msg ?>
      </div>

      <?php [$cls, $msg] = error_campo($errores, 'clave'); ?>
      <div class="form-field">
        <label class="form-label" for="clave">Contraseña</label>
        <input type="password" class="form-control<?= $cls ?>" id="clave" name="clave" autocomplete="new-password" minlength="8" required aria-describedby="claveAyuda<?= $msg ? ' claveError' : '' ?>"<?= $msg ? ' aria-invalid="true"' : '' ?>>
        <small class="form-text" id="claveAyuda">Mínimo 8 caracteres. Mejor una frase que una palabra.</small>
        <?= $msg ?>
      </div>

      <?php [$cls, $msg] = error_campo($errores, 'clave2'); ?>
      <div class="form-field">
        <label class="form-label" for="clave2">Repite la contraseña</label>
        <input type="password" class="form-control<?= $cls ?>" id="clave2" name="clave2" autocomplete="new-password" required<?= $msg ? ' aria-describedby="clave2Error" aria-invalid="true"' : '' ?>>
        <?= $msg ?>
      </div>

      <button type="submit" class="btn-solid theme-primary btn-lg w-100">Crear cuenta</button>
      <p class="fs-xs fg-3 mb-0">Solo usamos tus datos para gestionar tus pedidos. (Tienda de ejemplo: no se envía nada.)</p>
    </form>
  </div>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
