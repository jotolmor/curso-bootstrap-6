<?php
/**
 * Cabecera del panel. Antes de incluirla, la página define:
 *   $tituloPagina  título
 *   $activo        'entradas' | 'comentarios' | 'categorias' | 'cuenta' (marca el menú)
 */
$usuario = usuario_actual();
$activo = $activo ?? '';

// Comentarios pendientes, para el aviso del menú
$pendientes = (int) consulta('SELECT COUNT(*) FROM comentarios WHERE aprobado = 0')->fetchColumn();

$menu = [
    'entradas'    => ['Entradas', 'file-earmark-text', 'index.php'],
    'comentarios' => ['Comentarios', 'chat-left-text', 'comentarios.php'],
    'categorias'  => ['Categorías', 'tags', 'categorias.php'],
    'cuenta'      => ['Mi cuenta', 'person-circle', 'cuenta.php'],
];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($tituloPagina ?? 'Panel') ?> · Panel · <?= e($CONFIG['sitio']['nombre']) ?></title>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛠️</text></svg>">
  <script>
    document.documentElement.dataset.bsTheme = localStorage.getItem('blog-tema') ||
      (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  </script>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/blog.css" rel="stylesheet">
</head>
<body class="bg-1">

  <a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido">Saltar al contenido</a>

  <!-- ==================== BARRA SUPERIOR ==================== -->
  <header class="d-flex align-items-center gap-3 px-4 py-2 border-bottom bg-body sticky-top">
    <?php if ($usuario): ?>
      <button type="button" class="btn-icon btn-outline theme-secondary lg:d-none" data-bs-toggle="drawer" data-bs-target="#menuPanel" aria-controls="menuPanel" aria-label="Abrir menú">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>
    <?php endif; ?>
    <a class="fw-bold fs-lg enlace-titulo me-auto" href="index.php">🛠️ Panel <span class="fg-3 fw-normal d-none sm:d-inline">· <?= e($CONFIG['sitio']['nombre']) ?></span></a>
    <a class="btn-text theme-secondary btn-sm" href="../index.php"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> <span class="d-none sm:d-inline">Ver el blog</span></a>
    <button type="button" class="btn-icon btn-text theme-secondary" id="botonTema" aria-label="Cambiar entre tema claro y oscuro">
      <i class="bi bi-circle-half" aria-hidden="true"></i>
    </button>
    <?php if ($usuario): ?>
      <span class="avatar avatar-subtle theme-primary" title="<?= e($usuario['nombre']) ?>" aria-hidden="true"><?= e(iniciales($usuario['nombre'])) ?></span>
    <?php endif; ?>
  </header>

  <div class="row g-0">
    <?php if ($usuario): ?>
      <!-- ==================== MENÚ LATERAL: drawer en móvil, columna en escritorio ==================== -->
      <div class="lg:col-3 xl:col-2 border-end bg-body panel-lateral">
        <dialog class="lg:drawer drawer-start" id="menuPanel" aria-labelledby="menuPanelTitulo">
          <div class="drawer-header">
            <h2 class="drawer-title fs-lg" id="menuPanelTitulo">Menú del panel</h2>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
          </div>
          <div class="drawer-body lg:flex-column lg:p-3">
            <nav class="nav nav-pills nav-pills-vertical w-100" aria-label="Secciones del panel">
              <?php foreach ($menu as $clave => [$texto, $icono, $url]): ?>
                <a class="nav-link justify-content-start<?= $activo === $clave ? ' active' : '' ?>" href="<?= $url ?>"<?= $activo === $clave ? ' aria-current="page"' : '' ?>>
                  <i class="bi bi-<?= $icono ?>" aria-hidden="true"></i> <?= $texto ?>
                  <?php if ($clave === 'comentarios' && $pendientes): ?>
                    <span class="badge theme-warning rounded-pill ms-auto"><?= $pendientes ?><span class="visually-hidden"> pendientes</span></span>
                  <?php endif; ?>
                </a>
              <?php endforeach; ?>
            </nav>
            <form method="post" action="salir.php" class="mt-4 w-100">
              <?= csrf_campo() ?>
              <button type="submit" class="btn-outline theme-danger btn-sm w-100"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Cerrar sesión</button>
            </form>
          </div>
        </dialog>
      </div>
    <?php endif; ?>

    <!-- ==================== CONTENIDO ==================== -->
    <main id="contenido" class="<?= $usuario ? 'lg:col-9 xl:col-10' : 'col-12' ?> p-4 md:p-8 vstack gap-6 min-w-0">
      <?= mostrar_flash() ?>
