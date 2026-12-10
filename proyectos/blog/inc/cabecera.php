<?php
/**
 * Cabecera común de la parte pública.
 * Antes de incluirla, la página puede definir:
 *   $tituloPagina  título de la pestaña
 *   $descripcion   resumen para buscadores
 *   $seccion       'inicio' o el slug de la categoría activa (marca el menú)
 */
$sitio = $CONFIG['sitio'];
$tituloCompleto = isset($tituloPagina) ? $tituloPagina . ' · ' . $sitio['nombre'] : $sitio['nombre'] . ' · ' . $sitio['lema'];
$seccion = $seccion ?? '';

// Categorías para el menú (con cuántas entradas publicadas tiene cada una)
$menuCategorias = consulta(
    "SELECT c.nombre, c.slug, COUNT(p.id) AS total
       FROM categorias c
       LEFT JOIN posts p ON p.categoria_id = c.id AND p.estado = 'publicado'
      GROUP BY c.id, c.nombre, c.slug
      ORDER BY c.nombre"
)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($tituloCompleto) ?></title>
  <meta name="description" content="<?= e($descripcion ?? $sitio['lema']) ?>">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📓</text></svg>">

  <!-- Tema claro/oscuro guardado: se aplica antes de pintar para que no parpadee -->
  <script>
    document.documentElement.dataset.bsTheme = localStorage.getItem('blog-tema') ||
      (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  </script>

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/blog.css" rel="stylesheet">
</head>
<body>

  <a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido">Saltar al contenido</a>

  <!-- ==================== CABECERA ==================== -->
  <header class="sticky-top border-bottom cabecera-blog">
    <nav class="navbar lg:navbar-expand" aria-label="Principal">
      <div class="container gap-2">
        <a class="navbar-brand fw-bold fs-xl" href="<?= e(url_inicio()) ?>">📓 <?= e($sitio['nombre']) ?></a>

        <dialog class="drawer drawer-end" id="menuBlog" aria-labelledby="menuBlogTitulo">
          <div class="drawer-header">
            <h2 class="drawer-title fs-lg" id="menuBlogTitulo">Menú</h2>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
          </div>
          <div class="drawer-body">
            <ul class="nav navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link<?= $seccion === 'inicio' ? ' active' : '' ?>" href="<?= e(url_inicio()) ?>"<?= $seccion === 'inicio' ? ' aria-current="page"' : '' ?>>Inicio</a>
              </li>
              <?php foreach ($menuCategorias as $cat): ?>
                <li class="nav-item">
                  <a class="nav-link<?= $seccion === $cat['slug'] ? ' active' : '' ?>" href="<?= e(url_categoria($cat['slug'])) ?>"<?= $seccion === $cat['slug'] ? ' aria-current="page"' : '' ?>><?= e($cat['nombre']) ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </dialog>

        <button type="button" class="btn-icon btn-text theme-secondary ms-auto" id="botonTema" aria-label="Cambiar entre tema claro y oscuro">
          <i class="bi bi-circle-half" aria-hidden="true"></i>
        </button>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menuBlog" aria-controls="menuBlog" aria-label="Abrir menú">
          <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
      </div>
    </nav>
  </header>

  <main id="contenido" class="container py-8 lg:py-12">
    <?php if (MODO_DEMO): ?>
      <div class="alert theme-warning align-items-center mb-6">
        <i class="bi bi-cone-striped" aria-hidden="true"></i>
        <p><strong>Demo estática.</strong> Así se ve el blog, pero aquí no hay PHP ni MySQL: el buscador, los comentarios y el panel de administración solo funcionan cuando lo instalas. <a class="alert-link" href="https://github.com/jotolmor/curso-bootstrap-6/tree/main/proyectos/blog">Código e instrucciones</a> · <a class="alert-link" href="../../../index.html">Volver al curso</a></p>
      </div>
    <?php endif; ?>
    <?php if ($avisos = mostrar_flash()): ?>
      <div class="vstack gap-3 mb-6"><?= $avisos ?></div>
    <?php endif; ?>
