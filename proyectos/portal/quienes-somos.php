<?php
// =============================================================
// QUIÉNES SOMOS: página casi estática.
// El equipo está en un array de PHP (no en la base de datos)
// para que veas que también se puede repetir HTML con un bucle.
// =============================================================
require __DIR__ . '/includes/arranque.php';

$equipo = [
    ['nombre' => 'Lucía Martín', 'puesto' => 'Dirección y proyectos', 'foto' => 'lucia',  'bio' => 'Doce años haciendo webs. Habla con los clientes antes de abrir el editor.'],
    ['nombre' => 'Marcos Gil',   'puesto' => 'Desarrollo',            'foto' => 'marcos', 'bio' => 'PHP, MySQL y Bootstrap. Si algo va lento, lo encuentra.'],
    ['nombre' => 'Sara López',   'puesto' => 'SEO y contenidos',      'foto' => 'sara',   'bio' => 'Convierte "queremos salir en Google" en un plan de tres pasos.'],
    ['nombre' => 'Iván Ortega',  'puesto' => 'Soporte y formación',   'foto' => 'ivan',   'bio' => 'El que coge el teléfono. Paciencia infinita y café cerca.'],
];

$valores = [
    ['icono' => 'chat-square-text', 'titulo' => 'Claridad',  'texto' => 'Presupuestos cerrados y explicaciones sin tecnicismos. Si no se entiende, lo repetimos.'],
    ['icono' => 'universal-access', 'titulo' => 'Accesibilidad', 'texto' => 'Webs que se pueden usar con teclado, con lector de pantalla y con prisa.'],
    ['icono' => 'hand-thumbs-up',   'titulo' => 'Cercanía',  'texto' => 'Sin centralitas ni tickets eternos: hablas con quien hace tu web.'],
];

$titulo = 'Quiénes somos';
$descripcion = 'Conoce al equipo de Atalaya, cómo trabajamos y lo que nos importa.';
$migas = [['Quiénes somos']];
require __DIR__ . '/includes/cabecera.php';
?>

    <!-- ---------- Presentación ---------- -->
    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="row g-8 align-items-center">
          <div class="lg:col-6">
            <h1 class="fs-4xl fw-bold mb-4" id="titulo-pagina">Quiénes somos</h1>
            <p class="fs-lg fg-2">Atalaya nació en 2023 en una mesa de cocina, con una idea sencilla: que las pequeñas empresas tengan webs tan buenas como las grandes, sin pagar como las grandes.</p>
            <p class="fg-2 mb-0">Hoy somos cinco personas en una oficina de la calle Mayor. Seguimos trabajando igual: pocos proyectos a la vez, bien hechos y explicados.</p>
          </div>
          <div class="lg:col-6">
            <img class="img-fluid rounded-7 shadow" src="https://picsum.photos/seed/equipo/720/480" width="720" height="480" loading="lazy" alt="Oficina luminosa con mesas de trabajo">
          </div>
        </div>
      </div>
    </section>

    <!-- ---------- Valores ---------- -->
    <section class="py-10 bg-1" aria-labelledby="titulo-valores">
      <div class="container">
        <h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-valores">Lo que nos importa</h2>
        <div class="row g-5">
<?php foreach ($valores as $valor): ?>
          <div class="md:col-4">
            <div class="card h-100">
              <div class="card-body">
                <p class="icono-servicio mb-4" aria-hidden="true"><i class="bi bi-<?= e($valor['icono']) ?>"></i></p>
                <h3 class="fs-xl fw-bold"><?= e($valor['titulo']) ?></h3>
                <p class="fg-2 mb-0"><?= e($valor['texto']) ?></p>
              </div>
            </div>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ---------- Equipo ---------- -->
    <section class="py-10" aria-labelledby="titulo-equipo">
      <div class="container">
        <h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-equipo">El equipo</h2>
        <div class="row g-6">
<?php foreach ($equipo as $persona): ?>
          <div class="sm:col-6 lg:col-3">
            <article class="text-center">
              <img class="foto-equipo rounded-circle mb-4 object-fit-cover" src="https://picsum.photos/seed/<?= e($persona['foto']) ?>/240/240" width="160" height="160" loading="lazy" alt="">
              <h3 class="fs-lg fw-bold mb-1"><?= e($persona['nombre']) ?></h3>
              <p class="fg-primary fw-semibold mb-2"><?= e($persona['puesto']) ?></p>
              <p class="fg-2 mb-0"><?= e($persona['bio']) ?></p>
            </article>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ---------- Cómo trabajamos ---------- -->
    <section class="py-10 bg-1" aria-labelledby="titulo-proceso">
      <div class="container">
        <h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-proceso">Cómo trabajamos</h2>
        <ol class="row g-5 list-unstyled mb-0 pasos">
          <li class="md:col-3"><span class="paso-numero" aria-hidden="true">1</span><h3 class="fs-lg fw-bold">Escuchamos</h3><p class="fg-2 mb-0">Una reunión para entender tu negocio y a tus clientes.</p></li>
          <li class="md:col-3"><span class="paso-numero" aria-hidden="true">2</span><h3 class="fs-lg fw-bold">Proponemos</h3><p class="fg-2 mb-0">Un boceto y un presupuesto cerrado, sin letra pequeña.</p></li>
          <li class="md:col-3"><span class="paso-numero" aria-hidden="true">3</span><h3 class="fs-lg fw-bold">Construimos</h3><p class="fg-2 mb-0">Con revisiones semanales para que nada te pille por sorpresa.</p></li>
          <li class="md:col-3"><span class="paso-numero" aria-hidden="true">4</span><h3 class="fs-lg fw-bold">Te acompañamos</h3><p class="fg-2 mb-0">Formación y soporte después de publicar.</p></li>
        </ol>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
