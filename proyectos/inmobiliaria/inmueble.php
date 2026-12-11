<?php
/* =========================================================
   inmueble.php?id=N: la ficha de un inmueble.
   Galería de fotos (carrusel), datos, descripción y un
   formulario de contacto que guarda el mensaje en la BD.
   ========================================================= */

require __DIR__ . '/includes/arranque.php';

$id = (int) ($_GET['id'] ?? 0);
$inmueble = inmueble($id);

if ($inmueble === null) {
    http_response_code(404);
    $titulo = 'Inmueble no encontrado · ' . SITIO_NOMBRE;
    require __DIR__ . '/includes/cabecera.php';
    echo '<div class="container py-12 text-center"><i class="bi bi-house-x fs-6xl fg-3" aria-hidden="true"></i>'
       . '<h1 class="fs-3xl fw-bold mt-4">Este inmueble ya no está disponible</h1>'
       . '<p class="fg-2">Puede que se haya vendido o alquilado. ¡Mira los demás!</p>'
       . '<a class="btn-solid theme-primary" href="inmuebles.php">Ver inmuebles</a></div>';
    require __DIR__ . '/includes/pie.php';
    exit;
}

// ¿Se ha enviado el formulario de contacto?
$errores = [];
$viejo = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $errores = guardarMensaje($_POST, $id);
    if (!$errores) {
        // Patrón PRG (Post/Redirect/Get): así, al recargar, no se envía dos veces
        flash('success', '¡Mensaje enviado! Te responderemos en menos de 24 horas laborables.');
        redirigir('inmueble.php?id=' . $id . '#contactar');
    }
    $viejo = $_POST;
}

$fotos = fotosDe($id);
$titulo = $inmueble['titulo'] . ' · ' . SITIO_NOMBRE;
$descripcion = mb_substr(str_replace("\n", ' ', $inmueble['descripcion']), 0, 155);
$activa = $inmueble['operacion'];
require __DIR__ . '/includes/cabecera.php';

$extras = [
    'ascensor' => ['bi-arrow-down-up', 'Ascensor'],
    'garaje'   => ['bi-car-front', 'Garaje'],
    'terraza'  => ['bi-flower1', 'Terraza'],
    'piscina'  => ['bi-water', 'Piscina'],
];
?>

<div class="container py-8">
  <nav aria-label="Ruta de la página" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a class="breadcrumb-link" href="index.php">Inicio</a></li>
      <li class="breadcrumb-divider" aria-hidden="true"></li>
      <li class="breadcrumb-item"><a class="breadcrumb-link" href="inmuebles.php?operacion=<?= e($inmueble['operacion']) ?>"><?= e(OPERACIONES[$inmueble['operacion']]) ?></a></li>
      <li class="breadcrumb-divider" aria-hidden="true"></li>
      <li class="breadcrumb-item"><a class="breadcrumb-link active" href="inmueble.php?id=<?= $id ?>" aria-current="page"><?= e($inmueble['referencia']) ?></a></li>
    </ol>
  </nav>

  <div class="row g-8">
    <div class="lg:col-8 vstack gap-6">

      <!-- ---------- Galería ---------- -->
      <div id="galeria" class="carousel" role="region" aria-roledescription="carrusel" aria-label="Fotos del inmueble">
        <div class="carousel-inner rounded-5 bg-2">
          <?php foreach ($fotos ?: [['ruta' => null, 'alt' => 'Sin fotos todavía']] as $n => $foto): ?>
            <div class="carousel-item<?= $n === 0 ? ' active' : '' ?>" role="group" aria-roledescription="diapositiva" aria-label="<?= $n + 1 ?> de <?= max(1, count($fotos)) ?>">
              <img src="<?= e(urlFoto($foto['ruta'])) ?>" width="1200" height="800" class="d-block w-100 h-auto ratio-4x3 object-fit-cover" alt="<?= e($foto['alt']) ?>"<?= $n > 0 ? ' loading="lazy"' : '' ?>>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($fotos) > 1): ?>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <button class="btn-icon btn-sm" type="button" data-bs-target="#galeria" data-bs-slide="prev">
              <span class="carousel-icon-prev" aria-hidden="true"></span>
              <span class="visually-hidden">Foto anterior</span>
            </button>
            <div class="carousel-indicators">
              <?php foreach ($fotos as $n => $foto): ?>
                <button type="button" data-bs-target="#galeria" data-bs-slide-to="<?= $n ?>"<?= $n === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Foto <?= $n + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
            <button class="btn-icon btn-sm" type="button" data-bs-target="#galeria" data-bs-slide="next">
              <span class="carousel-icon-next" aria-hidden="true"></span>
              <span class="visually-hidden">Foto siguiente</span>
            </button>
          </div>
        <?php endif; ?>
      </div>

      <!-- ---------- Datos principales ---------- -->
      <div>
        <div class="d-flex flex-wrap gap-2 mb-3">
          <span class="badge <?= $inmueble['operacion'] === 'venta' ? 'theme-primary' : 'theme-success' ?>"><?= e(OPERACIONES[$inmueble['operacion']]) ?></span>
          <span class="badge badge-subtle theme-secondary"><?= e(TIPOS[$inmueble['tipo']]) ?></span>
          <span class="badge badge-subtle theme-secondary">Ref. <?= e($inmueble['referencia']) ?></span>
        </div>
        <h1 class="fs-4xl fw-bold mb-2"><?= e($inmueble['titulo']) ?></h1>
        <p class="fg-2 fs-lg mb-0"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($inmueble['direccion']) ?> · <?= e($inmueble['zona']) ?></p>
      </div>

      <dl class="row row-cols-2 md:row-cols-4 g-4 text-center mb-0">
        <div class="col"><div class="border rounded-5 p-4 h-100"><dt class="fs-sm fg-2 fw-normal">Superficie</dt><dd class="fs-xl fw-bold mb-0"><?= (int) $inmueble['superficie'] ?> m²</dd></div></div>
        <div class="col"><div class="border rounded-5 p-4 h-100"><dt class="fs-sm fg-2 fw-normal">Habitaciones</dt><dd class="fs-xl fw-bold mb-0"><?= (int) $inmueble['habitaciones'] ?></dd></div></div>
        <div class="col"><div class="border rounded-5 p-4 h-100"><dt class="fs-sm fg-2 fw-normal">Baños</dt><dd class="fs-xl fw-bold mb-0"><?= (int) $inmueble['banos'] ?></dd></div></div>
        <div class="col"><div class="border rounded-5 p-4 h-100"><dt class="fs-sm fg-2 fw-normal">Certificado</dt><dd class="fs-xl fw-bold mb-0"><?= $inmueble['energia'] ? '<span class="energia energia-' . e(strtolower($inmueble['energia'])) . '">' . e($inmueble['energia']) . '</span>' : 'En trámite' ?></dd></div></div>
      </dl>

      <section aria-labelledby="tituloDescripcion">
        <h2 class="fs-2xl fw-bold" id="tituloDescripcion">Descripción</h2>
        <?php foreach (explode("\n", $inmueble['descripcion']) as $parrafo): if (trim($parrafo) !== ''): ?>
          <p><?= e($parrafo) ?></p>
        <?php endif; endforeach; ?>
      </section>

      <section aria-labelledby="tituloExtras">
        <h2 class="fs-2xl fw-bold" id="tituloExtras">Equipamiento</h2>
        <ul class="list-unstyled row row-cols-2 md:row-cols-4 g-3 mb-0">
          <?php foreach ($extras as $campo => [$icono, $texto]): $tiene = (bool) $inmueble[$campo]; ?>
            <li class="col <?= $tiene ? '' : 'fg-3 text-decoration-line-through' ?>">
              <i class="bi <?= $tiene ? $icono . ' fg-success' : 'bi-x-circle' ?>" aria-hidden="true"></i>
              <?= e($texto) ?><span class="visually-hidden"><?= $tiene ? ': sí' : ': no' ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    </div>

    <!-- ---------- Precio y contacto ---------- -->
    <aside class="lg:col-4">
      <div class="card lg:sticky-top shadow" id="contactar">
        <div class="card-body vstack gap-4">
          <p class="fs-3xl fw-bold mb-0 font-tabular-nums"><?= e(precio($inmueble['precio'], $inmueble['operacion'])) ?></p>
          <?php if ($inmueble['operacion'] === 'venta'): ?>
            <p class="fs-sm fg-2 mb-0"><?= number_format($inmueble['precio'] / max(1, $inmueble['superficie']), 0, ',', '.') ?> €/m²</p>
          <?php endif; ?>
          <h2 class="fs-lg fw-bold mb-0 border-top pt-4">¿Te interesa? Pregúntanos</h2>
          <?php pintarFlash(); ?>
          <?php
            $textoInicial = 'Hola, me interesa el inmueble ' . $inmueble['referencia'] . '. ¿Podemos concertar una visita?';
            require __DIR__ . '/includes/form-contacto.php';
          ?>
        </div>
      </div>
    </aside>
  </div>
</div>

<?php require __DIR__ . '/includes/pie.php'; ?>
