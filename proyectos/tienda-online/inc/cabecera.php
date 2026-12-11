<?php
// =========================================================
// Cabecera común. Antes de incluirla, cada página define:
//   $titulo → título de la pestaña
//   $raiz   → '' en la tienda, '../' en el panel admin/
//   $activo → qué enlace del menú se marca (opcional)
// =========================================================

$raiz   = $raiz ?? '';
$activo = $activo ?? '';
$assets = $raiz . RUTA_ASSETS_CURSO;
$u      = usuario();
$enAdmin = $raiz === '../';

// Categorías para el menú (una consulta pequeñita)
$menuCategorias = db()->query('SELECT nombre, slug FROM categorias ORDER BY id')->fetchAll();

function enlace_menu(string $href, string $texto, bool $esActivo): string
{
    return '<li class="nav-item"><a class="nav-link' . ($esActivo ? ' active" aria-current="page' : '')
         . '" href="' . e($href) . '">' . $texto . '</a></li>';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? TIENDA_NOMBRE) ?> · <?= e(TIENDA_NOMBRE) ?></title>
  <meta name="description" content="Tienda online de plantas de ejemplo del Curso Bootstrap 6 (PHP + MySQL).">
  <link rel="icon" href="<?= e($raiz) ?>assets/favicon.svg" type="image/svg+xml">
  <link href="<?= e($assets) ?>bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e($assets) ?>bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e($raiz) ?>assets/tienda.css" rel="stylesheet">
  <!-- Sin «defer»: aplica el modo oscuro guardado antes de pintar -->
  <script src="<?= e($raiz) ?>assets/tienda.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">
  <a class="visually-hidden-focusable btn-solid theme-primary position-absolute m-2" href="#contenido">Saltar al contenido</a>

  <nav class="navbar md:navbar-expand bg-1 border-bottom sticky-top" aria-label="Principal">
    <div class="container gap-2">
      <a class="navbar-brand fw-bold" href="<?= e($raiz) ?>index.php">
        <i class="bi bi-flower2 fg-success" aria-hidden="true"></i> <?= e(TIENDA_NOMBRE) ?>
        <?php if ($enAdmin): ?><span class="badge badge-subtle theme-secondary ms-1">Panel</span><?php endif; ?>
      </a>

      <dialog class="drawer drawer-start" id="menuPrincipal" aria-label="Menú">
        <div class="drawer-header">
          <p class="drawer-title fs-lg fw-bold mb-0">Menú</p>
          <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
        </div>
        <div class="drawer-body">
          <ul class="nav navbar-nav">
            <?php if ($enAdmin): ?>
              <?= enlace_menu('index.php', 'Resumen', $activo === 'resumen') ?>
              <?= enlace_menu('productos.php', 'Productos', $activo === 'productos') ?>
              <?= enlace_menu('pedidos.php', 'Pedidos', $activo === 'pedidos') ?>
              <?= enlace_menu('../index.php', '← Volver a la tienda', false) ?>
            <?php else: ?>
              <?= enlace_menu('index.php', 'Inicio', $activo === 'inicio') ?>
              <?= enlace_menu('catalogo.php', 'Catálogo', $activo === 'catalogo') ?>
              <li class="nav-item">
                <button class="nav-link<?= str_starts_with($activo, 'cat-') ? ' active' : '' ?>" type="button" data-bs-toggle="menu" aria-expanded="false">Categorías ▾</button>
                <div class="menu">
                  <?php foreach ($menuCategorias as $c): ?>
                    <a class="menu-item" href="catalogo.php?cat=<?= urlencode($c['slug']) ?>"<?= $activo === 'cat-' . $c['slug'] ? ' aria-current="page"' : '' ?>><?= e($c['nombre']) ?></a>
                  <?php endforeach; ?>
                </div>
              </li>
            <?php endif; ?>
          </ul>

          <!-- Buscador rápido (en el panel no hace falta) -->
          <?php if (!$enAdmin): ?>
            <form class="md:ms-auto mt-4 md:mt-0" method="get" action="catalogo.php" role="search">
              <label class="visually-hidden" for="buscarCabecera">Buscar en la tienda</label>
              <div class="input-group input-group-sm">
                <input type="search" class="form-control" id="buscarCabecera" name="q" placeholder="Buscar plantas…">
                <button type="submit" class="btn-subtle theme-secondary input-group-btn" aria-label="Buscar"><i class="bi bi-search" aria-hidden="true"></i></button>
              </div>
            </form>
          <?php endif; ?>
        </div>
      </dialog>

      <div class="d-flex align-items-center gap-1 ms-auto">
        <button type="button" class="btn-subtle theme-secondary btn-icon" data-tema aria-label="Cambiar modo claro u oscuro">
          <i class="bi bi-circle-half" aria-hidden="true"></i>
        </button>
        <?php if ($u): ?>
          <!-- Menú de la cuenta -->
          <div>
            <button class="btn-subtle theme-secondary" type="button" data-bs-toggle="menu" data-bs-placement="bottom-end" aria-expanded="false">
              <i class="bi bi-person-circle" aria-hidden="true"></i>
              <span class="d-none sm:d-inline"><?= e(strtok($u['nombre'], ' ')) ?></span>
              <span class="visually-hidden">: tu cuenta</span>
            </button>
            <div class="menu">
              <div class="menu-text">
                <strong class="d-block"><?= e($u['nombre']) ?></strong>
                <small class="fg-3"><?= e($u['email']) ?></small>
              </div>
              <hr class="menu-divider">
              <a class="menu-item" href="<?= e($raiz) ?>cuenta.php"><i class="bi bi-receipt" aria-hidden="true"></i> Mis pedidos</a>
              <?php if (es_admin()): ?>
                <a class="menu-item" href="<?= e($raiz) ?>admin/index.php"><i class="bi bi-speedometer2" aria-hidden="true"></i> Panel de administración</a>
              <?php endif; ?>
              <hr class="menu-divider">
              <form method="post" action="<?= e($raiz) ?>salir.php">
                <?= csrf_campo() ?>
                <button type="submit" class="menu-item theme-danger"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Salir</button>
              </form>
            </div>
          </div>
        <?php else: ?>
          <a class="btn-subtle theme-secondary" href="<?= e($raiz) ?>login.php"><i class="bi bi-person" aria-hidden="true"></i> <span class="visually-hidden">Entrar</span><span class="d-none sm:d-inline" aria-hidden="true">Entrar</span></a>
        <?php endif; ?>
        <?php if (!$enAdmin): ?>
          <a class="btn-outline theme-secondary" href="carrito.php">
            <i class="bi bi-bag" aria-hidden="true"></i>
            <span class="visually-hidden">Carrito:</span>
            <span class="badge theme-primary"><?= carrito_unidades() ?></span>
            <span class="visually-hidden">productos</span>
          </a>
        <?php endif; ?>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-label="Abrir menú">
          <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </nav>

  <main id="contenido" class="flex-grow-1">
    <?php $flashes = sacar_flashes(); ?>
    <?php if ($flashes): ?>
      <div class="container pt-6 vstack gap-3" role="status">
        <?php foreach ($flashes as $f): ?>
          <div class="alert theme-<?= e($f['tipo']) ?> align-items-center mb-0">
            <p class="mb-0"><?= e($f['mensaje']) ?></p>
            <button type="button" class="btn-close ms-auto flex-shrink-0" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
