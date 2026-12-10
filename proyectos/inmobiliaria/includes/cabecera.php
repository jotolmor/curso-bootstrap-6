<?php
/* =========================================================
   cabecera.php: el principio de cada página.
   Antes de incluirla, la página define:
     $titulo   → texto de la pestaña
     $activa   → qué enlace del menú se marca ('inicio', 'inmuebles', 'contacto', 'panel'...)
     $descripcion (opcional) → para Google
   ========================================================= */

$titulo      = $titulo ?? SITIO_NOMBRE;
$activa      = $activa ?? '';
$descripcion = $descripcion ?? 'Pisos, casas y locales en venta y alquiler. Encuentra tu próxima casa con ' . SITIO_NOMBRE . '.';
$enPanel     = RAIZ === '../';

/** Pinta un enlace del menú y lo marca si es la página actual. */
$enlace = function (string $clave, string $href, string $texto) use ($activa): string {
    $actual = $clave === $activa;
    return '<li class="nav-item"><a class="nav-link' . ($actual ? ' active' : '') . '" href="' . e($href) . '"'
        . ($actual ? ' aria-current="page"' : '') . '>' . $texto . '</a></li>';
};
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?></title>
  <meta name="description" content="<?= e($descripcion) ?>">
  <?php if ($enPanel): ?><meta name="robots" content="noindex"><?php endif; ?>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔑</text></svg>">

  <link href="<?= e(rutaBootstrap('bootstrap/css/bootstrap.min.css')) ?>" rel="stylesheet">
  <link href="<?= e(rutaBootstrap('bootstrap-icons/bootstrap-icons.min.css')) ?>" rel="stylesheet">
  <link href="<?= RAIZ ?>assets/css/inmobiliaria.css" rel="stylesheet">
  <script src="<?= RAIZ ?>assets/js/tema.js"></script>
</head>
<body>

  <a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido">Saltar al contenido</a>

  <header class="sticky-top border-bottom cabecera-sitio">
    <nav class="navbar lg:navbar-expand" aria-label="Principal">
      <div class="container gap-2">
        <a class="navbar-brand fw-bold fs-xl" href="<?= RAIZ ?>index.php">
          <i class="bi bi-key-fill fg-primary" aria-hidden="true"></i> <?= e(SITIO_NOMBRE) ?>
          <?php if ($enPanel): ?><span class="badge badge-subtle theme-secondary align-middle">Panel</span><?php endif; ?>
        </a>

        <dialog class="drawer drawer-end" id="menuPrincipal" aria-label="Menú">
          <div class="drawer-header">
            <h2 class="drawer-title fs-lg">Menú</h2>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
          </div>
          <div class="drawer-body">
            <ul class="nav navbar-nav lg:ms-auto">
              <?php if ($enPanel && usuarioActual()): ?>
                <?= $enlace('panel', 'index.php', '<i class="bi bi-house-gear" aria-hidden="true"></i> Inmuebles') ?>
                <?= $enlace('nuevo', 'inmueble.php', '<i class="bi bi-plus-circle" aria-hidden="true"></i> Nuevo') ?>
                <?php $sinLeer = mensajesSinLeer(); ?>
                <?= $enlace('mensajes', 'mensajes.php', '<i class="bi bi-envelope" aria-hidden="true"></i> Mensajes'
                    . ($sinLeer ? ' <span class="badge theme-danger">' . $sinLeer . '<span class="visually-hidden"> sin leer</span></span>' : '')) ?>
                <?= $enlace('', '../index.php', '<i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Ver la web') ?>
                <li class="nav-item">
                  <form method="post" action="salir.php">
                    <?= campoCsrf() ?>
                    <button class="nav-link" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Salir</button>
                  </form>
                </li>
              <?php elseif (!$enPanel): ?>
                <?= $enlace('inicio', 'index.php', 'Inicio') ?>
                <?= $enlace('venta', 'inmuebles.php?operacion=venta', 'Comprar') ?>
                <?= $enlace('alquiler', 'inmuebles.php?operacion=alquiler', 'Alquilar') ?>
                <?= $enlace('contacto', 'contacto.php', 'Vender / Contacto') ?>
              <?php endif; ?>
            </ul>
          </div>
        </dialog>

        <button class="btn-icon btn-text theme-secondary <?= $enPanel ? 'ms-auto' : 'ms-auto lg:ms-0' ?>" type="button" data-tema aria-label="Cambiar modo claro/oscuro">
          <i class="bi bi-circle-half" aria-hidden="true"></i>
        </button>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-label="Abrir menú">
          <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
      </div>
    </nav>
  </header>

  <main id="contenido">
