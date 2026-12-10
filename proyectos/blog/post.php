<?php
/**
 * Una entrada completa, con sus comentarios y el formulario para comentar.
 *   post.php?slug=mi-entrada
 */
require __DIR__ . '/inc/app.php';

$slug = (string) ($_GET['slug'] ?? '');
$post = consulta(
    "SELECT p.*, c.nombre AS categoria, c.slug AS categoria_slug, u.nombre AS autor
       FROM posts p
       LEFT JOIN categorias c ON c.id = p.categoria_id
       JOIN usuarios u ON u.id = p.autor_id
      WHERE p.slug = :slug AND p.estado = 'publicado'",
    ['slug' => $slug]
)->fetch();

if (!$post) {
    http_response_code(404);
    $tituloPagina = 'Entrada no encontrada';
    require __DIR__ . '/inc/cabecera.php';
    echo '<h1 class="fs-3xl fw-bold">No encontramos esa entrada</h1>'
       . '<p>Puede que se haya movido o que la dirección esté mal escrita. <a href="' . e(url_inicio()) . '">Volver a la portada</a></p>';
    require __DIR__ . '/inc/pie.php';
    exit;
}

/* ------------------------------------------------------------------
 * Nuevo comentario (llega por POST)
 * ------------------------------------------------------------------ */
$errores = [];
$datos = ['nombre' => '', 'email' => '', 'contenido' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_comprobar();

    // Trampa para robots: un campo oculto que una persona nunca rellena
    if (!empty($_POST['web'])) {
        redirigir(url_post($post['slug']));
    }

    foreach ($datos as $campo => $_) {
        $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    if (mb_strlen($datos['nombre']) < 2 || mb_strlen($datos['nombre']) > 60) {
        $errores['nombre'] = 'Escribe tu nombre (entre 2 y 60 caracteres).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 120) {
        $errores['email'] = 'Escribe un email válido, como nombre@dominio.es.';
    }
    if (mb_strlen($datos['contenido']) < 3 || mb_strlen($datos['contenido']) > 2000) {
        $errores['contenido'] = 'El comentario debe tener entre 3 y 2000 caracteres.';
    }

    if (!$errores) {
        consulta(
            'INSERT INTO comentarios (post_id, nombre, email, contenido) VALUES (:post, :nombre, :email, :contenido)',
            ['post' => $post['id']] + $datos
        );
        flash('success', '¡Gracias! Tu comentario se publicará cuando lo revisemos.');
        redirigir(url_post($post['slug']) . '#comentarios');
    }
}

// Comentarios ya aprobados, del más antiguo al más nuevo
$comentarios = consulta(
    'SELECT nombre, contenido, creado FROM comentarios
      WHERE post_id = :id AND aprobado = 1
      ORDER BY creado, id',
    ['id' => $post['id']]
)->fetchAll();

// Entradas de la misma categoría para "Sigue leyendo"
$relacionados = consulta(
    "SELECT titulo, slug, imagen FROM posts
      WHERE estado = 'publicado' AND categoria_id <=> :cat AND id <> :id
      ORDER BY publicado_en DESC LIMIT 2",
    ['cat' => $post['categoria_id'], 'id' => $post['id']]
)->fetchAll();

$tituloPagina = $post['titulo'];
$descripcion  = $post['resumen'];
$seccion      = $post['categoria_slug'] ?? '';
require __DIR__ . '/inc/cabecera.php';

/** Clase y atributos de un campo según tenga error o no. */
$campo = fn(string $n) => isset($errores[$n]) ? ' is-invalid" aria-invalid="true' : '';
?>

<div class="row g-8">
  <article class="lg:col-8 min-w-0">

    <nav aria-label="Ruta de la página">
      <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?= e(url_inicio()) ?>"><i class="bi bi-house-door" aria-hidden="true"></i> Inicio</a></li>
        <?php if ($post['categoria']): ?>
          <li class="breadcrumb-divider" aria-hidden="true"></li>
          <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?= e(url_categoria($post['categoria_slug'])) ?>"><?= e($post['categoria']) ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-divider" aria-hidden="true"></li>
        <li class="breadcrumb-item"><span class="breadcrumb-link active text-truncate" aria-current="page"><?= e($post['titulo']) ?></span></li>
      </ol>
    </nav>

    <header class="mb-6">
      <h1 class="fs-5xl fw-bold lh-1 mb-4"><?= e($post['titulo']) ?></h1>
      <p class="fs-lg fg-2"><?= e($post['resumen']) ?></p>
      <div class="d-flex align-items-center gap-3">
        <span class="avatar avatar-subtle theme-primary" aria-hidden="true"><?= e(iniciales($post['autor'])) ?></span>
        <div class="fs-sm">
          <strong><?= e($post['autor']) ?></strong>
          <div class="fg-3">
            <time datetime="<?= e(substr($post['publicado_en'], 0, 10)) ?>"><?= fecha_es($post['publicado_en']) ?></time>
            · <?= minutos_lectura($post['contenido']) ?> min de lectura
          </div>
        </div>
      </div>
    </header>

    <img src="<?= e($post['imagen']) ?>" width="800" height="500" class="w-100 h-auto rounded-5 mb-8 object-fit-cover" alt="">

    <div class="contenido-post fs-lg">
      <?= formatear_contenido($post['contenido']) ?>
    </div>

    <?php if ($relacionados): ?>
      <!-- ---------- Sigue leyendo ---------- -->
      <section class="mt-12" aria-labelledby="sigueTitulo">
        <h2 class="fs-2xl fw-bold mb-4" id="sigueTitulo">Sigue leyendo</h2>
        <div class="row row-cols-1 sm:row-cols-2 g-4">
          <?php foreach ($relacionados as $r): ?>
            <div class="col">
              <a class="card h-100 overflow-hidden tarjeta-post enlace-titulo" href="<?= e(url_post($r['slug'])) ?>">
                <img src="<?= e($r['imagen']) ?>" width="800" height="500" class="card-img-top h-auto object-fit-cover" alt="" loading="lazy">
                <span class="card-body fw-bold"><?= e($r['titulo']) ?></span>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- ---------- Comentarios ---------- -->
    <section class="mt-12" id="comentarios" aria-labelledby="comTitulo">
      <h2 class="fs-2xl fw-bold mb-4" id="comTitulo">
        Comentarios <span class="badge badge-subtle theme-secondary rounded-pill align-middle"><?= count($comentarios) ?></span>
      </h2>

      <?php if (!$comentarios): ?>
        <p class="fg-2">Todavía no hay comentarios. ¡Estrena tú la conversación!</p>
      <?php else: ?>
        <ul class="list-unstyled vstack gap-4 mb-8">
          <?php foreach ($comentarios as $c): ?>
            <li class="d-flex gap-3">
              <span class="avatar avatar-subtle theme-secondary flex-shrink-0" aria-hidden="true"><?= e(iniciales($c['nombre'])) ?></span>
              <div class="card flex-grow-1 min-w-0">
                <div class="card-body">
                  <p class="mb-1"><strong><?= e($c['nombre']) ?></strong> <span class="fs-sm fg-3">· <?= fecha_es($c['creado']) ?></span></p>
                  <p class="mb-0 texto-comentario"><?= nl2br(e($c['contenido'])) ?></p>
                </div>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <div class="card bg-1">
        <div class="card-body p-6">
          <h3 class="fs-xl fw-bold mb-1">Deja tu comentario</h3>
          <p class="fg-2 fs-sm">Tu email no se publica. Los comentarios se revisan antes de aparecer.</p>

          <?php if (MODO_DEMO): ?>
            <div class="alert theme-info align-items-center mb-0">
              <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
              <p>En la demo estática no se pueden enviar comentarios. Instala el blog con XAMPP para probarlo.</p>
            </div>
          <?php else: ?>
            <?php if ($errores): ?>
              <div class="alert theme-danger align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <p>Revisa los campos marcados en rojo.</p>
              </div>
            <?php endif; ?>
            <form method="post" action="<?= e(url_post($post['slug'])) ?>#comentarios" class="row g-4" data-bs-validate novalidate>
              <?= csrf_campo() ?>
              <!-- Trampa anti-spam: invisible para las personas -->
              <div class="campo-trampa" aria-hidden="true">
                <label for="web">No rellenes este campo</label>
                <input type="text" id="web" name="web" tabindex="-1" autocomplete="off">
              </div>

              <div class="md:col-6 form-field">
                <label class="form-label" for="nombre">Nombre *</label>
                <input class="form-control<?= $campo('nombre') ?>" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" autocomplete="name" minlength="2" maxlength="60" required aria-describedby="nombreError">
                <div class="invalid-feedback" id="nombreError"><?= e($errores['nombre'] ?? 'Escribe tu nombre (al menos 2 letras).') ?></div>
              </div>
              <div class="md:col-6 form-field">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-control<?= $campo('email') ?>" id="email" name="email" value="<?= e($datos['email']) ?>" autocomplete="email" maxlength="120" required aria-describedby="emailAyuda emailError">
                <small class="form-text" id="emailAyuda">No se mostrará.</small>
                <div class="invalid-feedback" id="emailError"><?= e($errores['email'] ?? 'Escribe un email como nombre@dominio.es.') ?></div>
              </div>
              <div class="col-12 form-field">
                <label class="form-label" for="contenido">Comentario *</label>
                <textarea class="form-control<?= $campo('contenido') ?>" id="contenido" name="contenido" rows="4" minlength="3" maxlength="2000" required aria-describedby="contenidoError"><?= e($datos['contenido']) ?></textarea>
                <div class="invalid-feedback" id="contenidoError"><?= e($errores['contenido'] ?? 'Escribe al menos 3 caracteres.') ?></div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-solid theme-primary"><i class="bi bi-send" aria-hidden="true"></i> Enviar comentario</button>
              </div>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </article>

  <?php $busqueda = ''; require __DIR__ . '/inc/lateral.php'; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
