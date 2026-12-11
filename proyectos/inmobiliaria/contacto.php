<?php
/* =========================================================
   contacto.php: contacto general y «quiero vender mi casa».
   Usa el mismo formulario que la ficha, pero el mensaje se
   guarda sin inmueble (inmueble_id = NULL).
   ========================================================= */

require __DIR__ . '/includes/arranque.php';

$errores = [];
$viejo = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $errores = guardarMensaje($_POST, null);
    if (!$errores) {
        flash('success', '¡Gracias! Hemos recibido tu mensaje y te responderemos muy pronto.');
        redirigir('contacto.php');
    }
    $viejo = $_POST;
}

$titulo = 'Contacto y valoración gratis · ' . SITIO_NOMBRE;
$activa = 'contacto';
require __DIR__ . '/includes/cabecera.php';
?>

<div class="container py-12">
  <div class="row g-8">
    <div class="lg:col-5">
      <h1 class="fs-4xl fw-bold">Hablemos</h1>
      <p class="fs-lg fg-2">¿Buscas casa, quieres vender la tuya o tienes una duda? Escríbenos y te contestamos en menos de 24 horas laborables.</p>
      <ul class="list-unstyled vstack gap-4 mt-6">
        <li class="d-flex gap-3"><i class="bi bi-cash-coin fs-2xl fg-primary" aria-hidden="true"></i><div><strong>Valoración gratis</strong><br><span class="fg-2">Visitamos tu casa y te decimos cuánto vale de verdad.</span></div></li>
        <li class="d-flex gap-3"><i class="bi bi-camera fs-2xl fg-primary" aria-hidden="true"></i><div><strong>Reportaje de fotos</strong><br><span class="fg-2">Las fotos las hacemos nosotros, sin coste.</span></div></li>
        <li class="d-flex gap-3"><i class="bi bi-shield-check fs-2xl fg-primary" aria-hidden="true"></i><div><strong>Todo el papeleo</strong><br><span class="fg-2">Nota simple, certificado energético y notaría.</span></div></li>
      </ul>
    </div>
    <div class="lg:col-7">
      <div class="card shadow">
        <div class="card-body p-6">
          <h2 class="fs-xl fw-bold mb-4">Escríbenos</h2>
          <?php pintarFlash(); ?>
          <?php
            $textoInicial = '';
            require __DIR__ . '/includes/form-contacto.php';
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/pie.php'; ?>
