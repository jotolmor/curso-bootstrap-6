<?php
// =========================================================
// Catálogo: filtro por categoría, búsqueda, orden y páginas.
// Todo va en la URL (GET): se puede guardar y compartir.
// =========================================================
require __DIR__ . '/inc/funciones.php';

// ---- 1. Leer (y limpiar) lo que llega por la URL ----------
$cat    = trim((string) ($_GET['cat'] ?? ''));
$q      = trim((string) ($_GET['q'] ?? ''));
$orden  = (string) ($_GET['orden'] ?? 'novedades');
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

// Lista blanca de órdenes: el usuario elige una CLAVE, nunca
// escribe SQL. Así no hay inyección posible en el ORDER BY.
$ordenes = [
    'novedades'   => ['Novedades',          'p.creado DESC, p.id DESC'],
    'precio-asc'  => ['Precio: de menor a mayor', 'p.precio_cent ASC'],
    'precio-desc' => ['Precio: de mayor a menor', 'p.precio_cent DESC'],
    'nombre'      => ['Nombre (A-Z)',       'p.nombre ASC'],
];
if (!isset($ordenes[$orden])) {
    $orden = 'novedades';
}

// ---- 2. Categoría elegida (si la hay) ---------------------
$categoria = null;
if ($cat !== '') {
    $consulta = db()->prepare('SELECT * FROM categorias WHERE slug = ?');
    $consulta->execute([$cat]);
    $categoria = $consulta->fetch() ?: null;
    if (!$categoria) {
        http_response_code(404);
    }
}

// ---- 3. Montar el WHERE con marcadores ? -------------------
$where  = ['p.activo = 1'];
$params = [];
if ($categoria) {
    $where[]  = 'p.categoria_id = ?';
    $params[] = $categoria['id'];
}
if ($q !== '') {
    $where[]  = '(p.nombre LIKE ? OR p.descripcion LIKE ?)';
    // Escapamos los comodines % y _ que escriba el usuario
    $like     = '%' . addcslashes($q, '%_\\') . '%';
    $params[] = $like;
    $params[] = $like;
}
$whereSql = implode(' AND ', $where);

// ---- 4. Contar y paginar ----------------------------------
$consulta = db()->prepare("SELECT COUNT(*) FROM productos p WHERE $whereSql");
$consulta->execute($params);
$total   = (int) $consulta->fetchColumn();
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($pagina, $paginas);

$consulta = db()->prepare(
    "SELECT p.* FROM productos p
      WHERE $whereSql
      ORDER BY {$ordenes[$orden][1]}
      LIMIT " . POR_PAGINA . ' OFFSET ' . (($pagina - 1) * POR_PAGINA)
);
$consulta->execute($params);
$productos = $consulta->fetchAll();

// Enlace a otra página conservando el resto de filtros
function url_catalogo(array $cambios): string
{
    $actual = array_filter([
        'cat'    => $_GET['cat'] ?? '',
        'q'      => $_GET['q'] ?? '',
        'orden'  => $_GET['orden'] ?? '',
    ], fn ($v) => is_string($v) && $v !== '');
    $todo = array_filter(array_merge($actual, $cambios), fn ($v) => $v !== '' && $v !== null);
    return 'catalogo.php' . ($todo ? '?' . http_build_query($todo) : '');
}

$titulo = $categoria['nombre'] ?? ($q !== '' ? 'Buscar «' . $q . '»' : 'Catálogo');
$activo = $categoria ? 'cat-' . $categoria['slug'] : 'catalogo';
require __DIR__ . '/inc/cabecera.php';
?>

<div class="container pt-8">
  <?= $categoria
      ? migas(['Inicio' => 'index.php', 'Catálogo' => 'catalogo.php', $categoria['nombre'] => null])
      : migas(['Inicio' => 'index.php', 'Catálogo' => null]) ?>

  <h1 class="fs-4xl fw-bold mt-4 mb-2"><?= e($categoria['nombre'] ?? 'Todo el catálogo') ?></h1>
  <p class="fg-2 mb-6"><?= $categoria ? e($categoria['descripcion']) : 'Plantas, macetas y todo lo que necesitan para crecer.' ?></p>

  <?php if ($cat !== '' && !$categoria): ?>
    <div class="alert theme-warning"><p class="mb-0">Esa categoría no existe. Te enseñamos todo el catálogo.</p></div>
  <?php endif; ?>

  <!-- Filtros: un formulario GET normal y corriente -->
  <form class="row g-3 align-items-end mb-8" method="get" action="catalogo.php" role="search">
    <?php if ($categoria): ?><input type="hidden" name="cat" value="<?= e($categoria['slug']) ?>"><?php endif; ?>
    <div class="md:col-6 form-field">
      <label class="form-label" for="q">Buscar</label>
      <div class="input-group">
        <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Ej.: monstera, maceta, abono…">
        <button type="submit" class="btn-solid theme-primary input-group-btn"><i class="bi bi-search" aria-hidden="true"></i> Buscar</button>
      </div>
    </div>
    <div class="md:col-4 form-field">
      <label class="form-label" for="orden">Ordenar por</label>
      <select class="form-control" id="orden" name="orden" data-enviar-al-cambiar>
        <?php foreach ($ordenes as $clave => [$texto]): ?>
          <option value="<?= e($clave) ?>" <?= $clave === $orden ? 'selected' : '' ?>><?= e($texto) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="md:col-2">
      <?php if ($q !== '' || $orden !== 'novedades'): ?>
        <a class="btn-text theme-secondary w-100" href="<?= e(url_catalogo(['q' => '', 'orden' => '', 'pagina' => ''])) ?>">Quitar filtros</a>
      <?php endif; ?>
    </div>
  </form>

  <p class="fg-3 fs-sm" role="status"><?= $total ?> <?= $total === 1 ? 'producto' : 'productos' ?><?= $q !== '' ? ' para «' . e($q) . '»' : '' ?></p>

  <?php if (!$productos): ?>
    <div class="text-center py-12 bg-2 rounded-7">
      <i class="bi bi-search fs-4xl fg-3" aria-hidden="true"></i>
      <p class="fs-lg fw-semibold mt-3 mb-1">No hemos encontrado nada</p>
      <p class="fg-2 mb-4">Prueba con otra palabra o mira todo el catálogo.</p>
      <a class="btn-outline theme-primary" href="catalogo.php">Ver todo</a>
    </div>
  <?php else: ?>
    <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-4 g-5">
      <?php foreach ($productos as $p) { require __DIR__ . '/inc/tarjeta-producto.php'; } ?>
    </div>
  <?php endif; ?>

  <?php if ($paginas > 1): ?>
    <nav class="mt-8 d-flex justify-content-center" aria-label="Páginas del catálogo">
      <ul class="pagination">
        <?php if ($pagina > 1): ?>
          <li class="page-item"><a class="page-link" href="<?= e(url_catalogo(['pagina' => $pagina - 1])) ?>">Anterior</a></li>
        <?php else: ?>
          <li class="page-item disabled"><span class="page-link">Anterior</span></li>
        <?php endif; ?>
        <?php for ($n = 1; $n <= $paginas; $n++): ?>
          <li class="page-item<?= $n === $pagina ? ' active' : '' ?>">
            <a class="page-link" href="<?= e(url_catalogo(['pagina' => $n])) ?>"<?= $n === $pagina ? ' aria-current="page"' : '' ?>><?= $n ?></a>
          </li>
        <?php endfor; ?>
        <?php if ($pagina < $paginas): ?>
          <li class="page-item"><a class="page-link" href="<?= e(url_catalogo(['pagina' => $pagina + 1])) ?>">Siguiente</a></li>
        <?php else: ?>
          <li class="page-item disabled"><span class="page-link">Siguiente</span></li>
        <?php endif; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/inc/pie.php'; ?>
