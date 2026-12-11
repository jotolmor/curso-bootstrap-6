<?php
// =============================================================
// NOTICIAS: listado con filtro por categoría, buscador y paginación.
//   noticias.php                     → todas, página 1
//   noticias.php?categoria=consejos  → solo una categoría
//   noticias.php?q=bootstrap         → buscar
//   noticias.php?pagina=2            → segunda página
// =============================================================
require __DIR__ . '/includes/arranque.php';

const POR_PAGINA = 6;

$categorias = consultar('SELECT slug, nombre FROM categorias ORDER BY nombre');

// --- 1. Leer lo que pide la dirección (y no fiarse) ---
$categoria = (string) ($_GET['categoria'] ?? '');
$busqueda  = trim((string) ($_GET['q'] ?? ''));
$pagina    = max(1, (int) ($_GET['pagina'] ?? 1));

// Solo aceptamos categorías que existan.
$nombreCategoria = null;
foreach ($categorias as $c) {
    if ($c['slug'] === $categoria) {
        $nombreCategoria = $c['nombre'];
    }
}
if ($nombreCategoria === null) {
    $categoria = '';
}

// --- 2. Montar el WHERE con parámetros ---
// Vamos sumando condiciones y sus valores por separado.
$condiciones = [];
$parametros  = [];
if ($categoria !== '') {
    $condiciones[] = 'c.slug = ?';
    $parametros[]  = $categoria;
}
if ($busqueda !== '') {
    $condiciones[] = '(n.titulo LIKE ? OR n.resumen LIKE ? OR n.contenido LIKE ?)';
    $patron = '%' . addcslashes($busqueda, '%_\\') . '%';   // % y _ son comodines en LIKE
    array_push($parametros, $patron, $patron, $patron);
}
$where = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';

// --- 3. Contar y paginar ---
$total = (int) consultar_uno(
    "SELECT COUNT(*) AS total FROM noticias n JOIN categorias c ON c.id = n.categoria_id $where",
    $parametros
)['total'];
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($pagina, $paginas);
$desde   = ($pagina - 1) * POR_PAGINA;

// LIMIT y OFFSET son números que calculamos nosotros (no vienen tal cual del usuario).
$noticias = consultar(
    "SELECT n.slug, n.titulo, n.resumen, n.imagen, n.publicada_en, c.nombre AS categoria
       FROM noticias n
       JOIN categorias c ON c.id = n.categoria_id
       $where
      ORDER BY n.publicada_en DESC
      LIMIT " . POR_PAGINA . " OFFSET $desde",
    $parametros
);

/** Enlace a otra página del listado conservando el filtro y la búsqueda. */
function enlace_listado(array $cambios): string
{
    global $categoria, $busqueda;
    $parametros = array_filter(
        array_merge(['categoria' => $categoria, 'q' => $busqueda], $cambios),
        fn ($valor) => $valor !== '' && $valor !== 1
    );
    return url('noticias.php', $parametros);
}

$titulo = $nombreCategoria ? "Noticias: $nombreCategoria" : 'Noticias';
$descripcion = 'Novedades, consejos y casos de éxito del equipo de Atalaya.';
$migas = $nombreCategoria ? [['Noticias', 'noticias.php'], [$nombreCategoria]] : [['Noticias']];
require __DIR__ . '/includes/cabecera.php';
?>

    <section class="py-10" aria-labelledby="titulo-pagina">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-4 mb-6">
          <div>
            <h1 class="fs-4xl fw-bold mb-2" id="titulo-pagina"><?= e($titulo) ?></h1>
            <p class="fg-2 mb-0" role="status">
              <?= $total === 1 ? '1 noticia' : e((string) $total) . ' noticias' ?><?= $busqueda !== '' ? ' para «' . e($busqueda) . '»' : '' ?>
            </p>
          </div>

          <!-- Buscador: un formulario GET normal. El resultado se puede compartir. -->
          <form class="d-flex gap-2" method="get" action="<?= e(url('noticias.php')) ?>" role="search">
<?php if ($categoria !== ''): ?>
            <input type="hidden" name="categoria" value="<?= e($categoria) ?>">
<?php endif; ?>
            <label class="visually-hidden" for="q">Buscar noticias</label>
            <input class="form-control" type="search" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar…">
            <button class="btn-solid theme-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Buscar</span></button>
          </form>
        </div>

        <!-- Filtro por categoría -->
        <nav class="mb-8" aria-label="Categorías">
          <ul class="nav nav-pills gap-2">
            <li class="nav-item"><a class="nav-link<?= $categoria === '' ? ' active" aria-current="page' : '' ?>" href="<?= e(enlace_listado(['categoria' => '', 'pagina' => 1])) ?>">Todas</a></li>
<?php foreach ($categorias as $c): ?>
            <li class="nav-item"><a class="nav-link<?= $categoria === $c['slug'] ? ' active" aria-current="page' : '' ?>" href="<?= e(enlace_listado(['categoria' => $c['slug'], 'pagina' => 1])) ?>"><?= e($c['nombre']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </nav>

<?php if (!$noticias): ?>
        <div class="alert theme-info">
          <div>No hay noticias que coincidan. <a class="alert-link" href="<?= e(url('noticias.php')) ?>">Ver todas</a>.</div>
        </div>
<?php else: ?>
        <div class="row g-5">
<?php foreach ($noticias as $noticia): ?>
          <div class="md:col-6 lg:col-4">
<?php require __DIR__ . '/includes/tarjeta-noticia.php'; ?>
          </div>
<?php endforeach; ?>
        </div>
<?php endif; ?>

<?php if ($paginas > 1): ?>
        <!-- Paginación -->
        <nav class="mt-10 d-flex justify-content-center" aria-label="Páginas de noticias">
          <ul class="pagination">
<?php if ($pagina > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= e(enlace_listado(['pagina' => $pagina - 1])) ?>">Anterior</a></li>
<?php else: ?>
            <li class="page-item disabled"><span class="page-link">Anterior</span></li>
<?php endif; ?>
<?php for ($i = 1; $i <= $paginas; $i++): ?>
<?php if ($i === $pagina): ?>
            <li class="page-item active"><a class="page-link" href="<?= e(enlace_listado(['pagina' => $i])) ?>" aria-current="page"><?= $i ?></a></li>
<?php else: ?>
            <li class="page-item"><a class="page-link" href="<?= e(enlace_listado(['pagina' => $i])) ?>"><?= $i ?></a></li>
<?php endif; ?>
<?php endfor; ?>
<?php if ($pagina < $paginas): ?>
            <li class="page-item"><a class="page-link" href="<?= e(enlace_listado(['pagina' => $pagina + 1])) ?>">Siguiente</a></li>
<?php else: ?>
            <li class="page-item disabled"><span class="page-link">Siguiente</span></li>
<?php endif; ?>
          </ul>
        </nav>
<?php endif; ?>
      </div>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
