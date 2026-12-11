<?php
// =============================================================
// CONTACTO: el formulario guarda el mensaje en la tabla "mensajes".
// Flujo típico de un formulario en PHP:
//   1. GET  → se pinta el formulario vacío.
//   2. POST → se valida. Si hay errores, se vuelve a pintar con ellos.
//   3. Si todo va bien, se guarda y se REDIRIGE (patrón POST/Redirect/GET:
//      así, al recargar la página, el mensaje no se envía dos veces).
// =============================================================
require __DIR__ . '/includes/arranque.php';

$usuario   = usuario_actual();
$servicios = consultar('SELECT id, slug, titulo FROM servicios ORDER BY orden');
$errores   = [];

// Valores iniciales: si hay sesión, rellenamos nombre y correo.
$datos = [
    'nombre'   => $usuario['nombre'] ?? '',
    'email'    => $usuario['email'] ?? '',
    'servicio' => (string) ($_GET['servicio'] ?? ''),   // viene de "Pedir presupuesto"
    'asunto'   => '',
    'mensaje'  => '',
];

if (es_post()) {
    comprobar_csrf();

    foreach (array_keys($datos) as $nombreCampo) {
        $datos[$nombreCampo] = campo($nombreCampo);
    }

    // Trampa para robots ("honeypot"): un campo oculto que una persona
    // nunca rellena. Si viene con algo, fingimos que todo fue bien.
    if (campo('web') !== '') {
        avisar('¡Gracias! Te responderemos pronto.');
        redirigir('contacto.php');
    }

    // --- Validación en el servidor (la del navegador se puede saltar) ---
    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 80) {
        $errores['nombre'] = 'Escribe tu nombre (de 2 a 80 letras).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 190) {
        $errores['email'] = 'Ese correo no parece válido.';
    }
    $idServicio = null;
    if ($datos['servicio'] !== '') {
        foreach ($servicios as $s) {
            if ($s['slug'] === $datos['servicio']) {
                $idServicio = $s['id'];
            }
        }
        if ($idServicio === null) {
            $errores['servicio'] = 'Elige un servicio de la lista.';
        }
    }
    if (mb_strlen($datos['asunto']) < 3 || mb_strlen($datos['asunto']) > 150) {
        $errores['asunto'] = 'El asunto debe tener de 3 a 150 caracteres.';
    }
    if (mb_strlen($datos['mensaje']) < 10 || mb_strlen($datos['mensaje']) > 3000) {
        $errores['mensaje'] = 'Cuéntanos un poco más (de 10 a 3000 caracteres).';
    }
    if (!isset($_POST['privacidad'])) {
        $errores['privacidad'] = 'Necesitamos tu permiso para guardar el mensaje.';
    }

    if (!$errores) {
        ejecutar(
            'INSERT INTO mensajes (usuario_id, servicio_id, nombre, email, asunto, mensaje)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$usuario['id'] ?? null, $idServicio, $datos['nombre'], $datos['email'], $datos['asunto'], $datos['mensaje']]
        );
        avisar('¡Mensaje enviado! Te responderemos en un día laborable.');
        redirigir('contacto.php');
    }
}

$titulo = 'Contacto';
$descripcion = 'Escríbenos para pedir presupuesto o resolver dudas. Respondemos en un día laborable.';
$migas = [['Contacto']];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="row g-8">
          <div class="lg:col-4">
            <h1 class="fs-4xl fw-bold mb-3" id="titulo-pagina">Contacto</h1>
            <p class="fs-lg fg-2 mb-6">Cuéntanos qué necesitas. Te respondemos en un día laborable, sin compromiso.</p>
            <ul class="list-unstyled vstack gap-4 mb-0">
              <li class="d-flex gap-3"><i class="bi bi-geo-alt fs-xl fg-primary" aria-hidden="true"></i><span><strong>Oficina</strong><br>Calle Mayor, 21, 1.º · Villaejemplo</span></li>
              <li class="d-flex gap-3"><i class="bi bi-telephone fs-xl fg-primary" aria-hidden="true"></i><span><strong>Teléfono</strong><br><a href="tel:900000000">900 000 000</a></span></li>
              <li class="d-flex gap-3"><i class="bi bi-clock fs-xl fg-primary" aria-hidden="true"></i><span><strong>Horario</strong><br>Lunes a viernes, de 9:00 a 14:00</span></li>
            </ul>
          </div>

          <div class="lg:col-8">
            <div class="card">
              <div class="card-body p-6">
<?php if ($errores): ?>
                <div class="alert theme-danger" role="alert">Revisa los campos marcados en rojo.</div>
<?php endif; ?>
                <form class="row g-5 align-items-start" method="post" action="<?= e(url('contacto.php')) ?>" data-bs-validate novalidate>
                  <?= campo_csrf() ?>

                  <div class="md:col-6 form-field">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input <?= estado_campo($errores, 'nombre') ?> id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" autocomplete="name" minlength="2" maxlength="80" required>
                    <?= error_campo($errores, 'nombre', 'Escribe tu nombre.') ?>
                  </div>

                  <div class="md:col-6 form-field">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input <?= estado_campo($errores, 'email') ?> type="email" id="email" name="email" value="<?= e($datos['email']) ?>" autocomplete="email" maxlength="190" required>
                    <?= error_campo($errores, 'email', 'Escribe un correo válido.') ?>
                  </div>

                  <div class="md:col-6 form-field">
                    <label class="form-label" for="servicio">Servicio <span class="fg-3 fw-normal">(opcional)</span></label>
                    <select <?= estado_campo($errores, 'servicio') ?> id="servicio" name="servicio">
                      <option value="">Todavía no lo sé</option>
<?php foreach ($servicios as $s): ?>
                      <option value="<?= e($s['slug']) ?>"<?= $datos['servicio'] === $s['slug'] ? ' selected' : '' ?>><?= e($s['titulo']) ?></option>
<?php endforeach; ?>
                    </select>
                    <?= error_campo($errores, 'servicio', 'Elige un servicio de la lista.') ?>
                  </div>

                  <div class="md:col-6 form-field">
                    <label class="form-label" for="asunto">Asunto</label>
                    <input <?= estado_campo($errores, 'asunto') ?> id="asunto" name="asunto" value="<?= e($datos['asunto']) ?>" minlength="3" maxlength="150" required>
                    <?= error_campo($errores, 'asunto', 'Escribe un asunto (mínimo 3 letras).') ?>
                  </div>

                  <div class="col-12 form-field">
                    <label class="form-label" for="mensaje">Mensaje</label>
                    <textarea <?= estado_campo($errores, 'mensaje') ?> id="mensaje" name="mensaje" rows="6" minlength="10" maxlength="3000" required><?= e($datos['mensaje']) ?></textarea>
                    <?= error_campo($errores, 'mensaje', 'Cuéntanos un poco más (mínimo 10 caracteres).') ?>
                  </div>

                  <!-- Trampa para robots: oculta a las personas (CSS) y a los lectores de pantalla (aria-hidden). -->
                  <div class="campo-trampa" aria-hidden="true">
                    <label for="web">No rellenes este campo</label>
                    <input type="text" id="web" name="web" tabindex="-1" autocomplete="off">
                  </div>

                  <div class="col-12 form-field">
                    <input <?= estado_campo($errores, 'privacidad', 'check') ?> type="checkbox" id="privacidad" name="privacidad" value="1" required<?= isset($_POST['privacidad']) ? ' checked' : '' ?>>
                    <label for="privacidad">Acepto que guardéis mi mensaje para responderme.</label>
                    <?= error_campo($errores, 'privacidad', 'Marca la casilla para poder enviarlo.') ?>
                  </div>

                  <div class="col-12">
                    <button class="btn-solid theme-primary btn-lg" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Enviar mensaje</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
