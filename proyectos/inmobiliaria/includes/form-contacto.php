<?php
/* =========================================================
   form-contacto.php: el formulario de contacto.
   Lo usan la ficha de cada inmueble y la página de contacto.
   Variables que espera:
     $errores  → errores de guardarMensaje() (o [])
     $viejo    → lo que escribió la persona, para no perderlo
     $textoInicial → texto de ejemplo para el mensaje
   La validación se hace DOS veces: en el navegador
   (data-bs-validate, para avisar rápido) y en PHP (la de verdad).
   ========================================================= */

$valor = fn(string $campo) => e($viejo[$campo] ?? '');
?>
<form method="post" class="vstack gap-4" data-bs-validate novalidate>
  <?= campoCsrf() ?>

  <?php if ($errores): ?>
    <div class="alert theme-danger" role="alert">Revisa los campos marcados en rojo.</div>
  <?php endif; ?>

  <div class="form-field">
    <label class="form-label" for="cNombre">Nombre *</label>
    <input class="form-control<?= claseCampo($errores, 'nombre') ?>" id="cNombre" name="nombre" value="<?= $valor('nombre') ?>" autocomplete="name" minlength="2" maxlength="100" required aria-describedby="cNombreError">
    <div class="invalid-feedback" id="cNombreError"><?= e($errores['nombre'] ?? 'Escribe tu nombre (al menos 2 letras).') ?></div>
  </div>

  <div class="row g-4">
    <div class="sm:col-7 form-field">
      <label class="form-label" for="cEmail">Email *</label>
      <input class="form-control<?= claseCampo($errores, 'email') ?>" type="email" id="cEmail" name="email" value="<?= $valor('email') ?>" autocomplete="email" maxlength="150" required aria-describedby="cEmailError">
      <div class="invalid-feedback" id="cEmailError"><?= e($errores['email'] ?? 'Escribe un email como nombre@dominio.es.') ?></div>
    </div>
    <div class="sm:col-5 form-field">
      <label class="form-label" for="cTelefono">Teléfono</label>
      <input class="form-control<?= claseCampo($errores, 'telefono') ?>" type="tel" id="cTelefono" name="telefono" value="<?= $valor('telefono') ?>" autocomplete="tel" inputmode="tel" pattern="[0-9 +]{9,20}" aria-describedby="cTelefonoError">
      <div class="invalid-feedback" id="cTelefonoError"><?= e($errores['telefono'] ?? 'Solo números y espacios (al menos 9 cifras).') ?></div>
    </div>
  </div>

  <div class="form-field">
    <label class="form-label" for="cMensaje">Mensaje *</label>
    <textarea class="form-control<?= claseCampo($errores, 'mensaje') ?>" id="cMensaje" name="mensaje" rows="4" minlength="10" maxlength="2000" required aria-describedby="cMensajeError"><?= isset($viejo['mensaje']) ? $valor('mensaje') : e($textoInicial ?? '') ?></textarea>
    <div class="invalid-feedback" id="cMensajeError"><?= e($errores['mensaje'] ?? 'Cuéntanos algo más (al menos 10 caracteres).') ?></div>
  </div>

  <!-- Campo trampa para robots: oculto a la vista y a los lectores de pantalla -->
  <div class="campo-trampa" aria-hidden="true">
    <label for="cWeb">No rellenes este campo</label>
    <input id="cWeb" name="web" tabindex="-1" autocomplete="off">
  </div>

  <div class="form-field">
    <input type="checkbox" class="check<?= claseCampo($errores, 'privacidad') ?>" id="cPrivacidad" name="privacidad" value="1" required<?= !empty($viejo['privacidad']) ? ' checked' : '' ?>>
    <div class="form-field-content">
      <label for="cPrivacidad">Acepto que guardéis mis datos para responderme *</label>
      <div class="invalid-feedback">Tienes que aceptarlo para que podamos contestarte.</div>
    </div>
  </div>

  <button class="btn-solid theme-primary btn-lg" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Enviar mensaje</button>
</form>
