<?php
// =============================================================
// CABECERA COMÚN: se incluye al principio de cada página.
// Antes de incluirla, la página puede definir:
//   $titulo      → texto de la pestaña del navegador
//   $descripcion → resumen para Google
//   $migas       → [['Noticias', 'noticias.php'], ['Título actual']]
// =============================================================

$titulo      = $titulo ?? 'Consultoría digital para pymes';
$descripcion = $descripcion ?? 'Atalaya es una consultoría digital ficticia: diseño web, tiendas online, SEO, mantenimiento y formación para pymes.';
$migas       = $migas ?? [];
$usuario     = usuario_actual();
$avisos      = sacar_avisos();
?>
<!doctype html>
<html lang="es"<?= MODO_DEMO ? ' data-demo' : '' ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · <?= e($config['nombre_sitio']) ?></title>
  <meta name="description" content="<?= e($descripcion) ?>">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🗼</text></svg>">

  <link href="<?= e(bootstrap('bootstrap/css/bootstrap.min.css')) ?>" rel="stylesheet">
  <link href="<?= e(bootstrap('bootstrap-icons/bootstrap-icons.min.css')) ?>" rel="stylesheet">
  <link href="<?= e(recurso('assets/css/portal.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-dvh-100">

  <a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido">Saltar al contenido</a>

<?php if (MODO_DEMO): ?>
  <p class="aviso-demo mb-0 py-2 text-center fs-sm">
    <i class="bi bi-eye" aria-hidden="true"></i>
    Vista estática de demostración: los formularios y el área privada solo funcionan instalando el portal con PHP y MySQL.
  </p>
<?php endif; ?>

  <!-- ==================== CABECERA (inicio) ==================== -->
  <header class="sticky-top border-bottom cabecera-sitio">
    <nav class="navbar lg:navbar-expand" aria-label="Principal">
      <div class="container gap-2">
        <a class="navbar-brand fw-bold fs-xl" href="<?= e(url('index.php')) ?>">
          <i class="bi bi-broadcast-pin fg-primary" aria-hidden="true"></i> <?= e($config['nombre_sitio']) ?>
        </a>

        <dialog class="drawer drawer-end" id="menuPrincipal" aria-label="Menú">
          <div class="drawer-header">
            <h2 class="drawer-title fs-lg">Menú</h2>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
          </div>
          <div class="drawer-body lg:align-items-center gap-3">
            <ul class="nav navbar-nav lg:ms-auto">
              <li class="nav-item"><a <?= atributos_menu('index.php') ?> href="<?= e(url('index.php')) ?>">Inicio</a></li>
              <li class="nav-item"><a <?= atributos_menu('quienes-somos.php') ?> href="<?= e(url('quienes-somos.php')) ?>">Quiénes somos</a></li>
              <li class="nav-item"><a <?= atributos_menu('servicios.php', 'servicio.php') ?> href="<?= e(url('servicios.php')) ?>">Servicios</a></li>
              <li class="nav-item"><a <?= atributos_menu('noticias.php', 'noticia.php') ?> href="<?= e(url('noticias.php')) ?>">Noticias</a></li>
              <li class="nav-item"><a <?= atributos_menu('contacto.php') ?> href="<?= e(url('contacto.php')) ?>">Contacto</a></li>
            </ul>

            <div class="d-flex flex-wrap gap-2 lg:ms-3">
<?php if ($usuario): ?>
              <!-- Con sesión: menú con el nombre del usuario -->
              <div>
                <button class="btn-outline theme-secondary" type="button" data-bs-toggle="menu" aria-expanded="false">
                  <i class="bi bi-person-circle" aria-hidden="true"></i> <?= e(explode(' ', $usuario['nombre'])[0]) ?> ▾
                </button>
                <div class="menu">
                  <a class="menu-item" href="<?= e(url('area/index.php')) ?>"><i class="bi bi-speedometer2 menu-item-icon" aria-hidden="true"></i> Mi área</a>
                  <a class="menu-item" href="<?= e(url('area/perfil.php')) ?>"><i class="bi bi-person-gear menu-item-icon" aria-hidden="true"></i> Mi perfil</a>
<?php if ($usuario['rol'] === 'admin'): ?>
                  <a class="menu-item" href="<?= e(url('area/mensajes.php')) ?>"><i class="bi bi-inbox menu-item-icon" aria-hidden="true"></i> Mensajes recibidos</a>
<?php endif; ?>
                  <hr class="menu-divider">
                  <!-- Salir va por POST y con token: un simple enlace podría usarse para echarte. -->
                  <form method="post" action="<?= e(url('salir.php')) ?>">
                    <?= campo_csrf() ?>
                    <button class="menu-item theme-danger" type="submit"><i class="bi bi-box-arrow-right menu-item-icon" aria-hidden="true"></i> Salir</button>
                  </form>
                </div>
              </div>
<?php else: ?>
              <a class="btn-outline theme-secondary" href="<?= e(url('entrar.php')) ?>">Entrar</a>
              <a class="btn-solid theme-primary" href="<?= e(url('registro.php')) ?>">Crear cuenta</a>
<?php endif; ?>
            </div>
          </div>
        </dialog>

        <button class="btn-icon navbar-toggler ms-auto" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-label="Abrir menú">
          <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
      </div>
    </nav>
  </header>
  <!-- ==================== CABECERA (fin) ==================== -->

  <main id="contenido" class="flex-grow-1">

<?php if ($migas): ?>
    <!-- Migas de pan: dónde estás dentro del portal -->
    <div class="container pt-5">
      <nav aria-label="Ruta de la página">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?= e(url('index.php')) ?>">Inicio</a></li>
<?php foreach ($migas as $miga): ?>
          <li class="breadcrumb-divider" aria-hidden="true"></li>
<?php if (isset($miga[1])): ?>
          <li class="breadcrumb-item"><a class="breadcrumb-link" href="<?= e(url($miga[1])) ?>"><?= e($miga[0]) ?></a></li>
<?php else: ?>
          <li class="breadcrumb-item"><span class="breadcrumb-link active" aria-current="page"><?= e($miga[0]) ?></span></li>
<?php endif; ?>
<?php endforeach; ?>
        </ol>
      </nav>
    </div>
<?php endif; ?>

<?php if ($avisos): ?>
    <!-- Avisos de una sola vez: "Te has registrado", "Mensaje enviado"… -->
    <div class="container pt-5">
<?php foreach ($avisos as $aviso): ?>
      <div class="alert theme-<?= e($aviso['tipo']) ?>" role="status"><?= e($aviso['texto']) ?></div>
<?php endforeach; ?>
    </div>
<?php endif; ?>
