<?php
/* =========================================================
   inmuebles.php: el listado con filtros de búsqueda.
   Los filtros viajan en la URL (método GET), así cada
   búsqueda se puede guardar en favoritos o compartir.
   ========================================================= */

require __DIR__ . '/includes/arranque.php';

$f = leerFiltros($_GET);
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));
$resultado = buscarInmuebles($f, $pagina);
$totalPaginas = max(1, (int) ceil($resultado['total'] / POR_PAGINA));
$zonas = zonas();

// Título según lo que se busca: «Pisos en venta», «Inmuebles en alquiler»...
$plurales = ['piso' => 'Pisos', 'atico' => 'Áticos', 'casa' => 'Casas', 'chalet' => 'Chalets',
             'estudio' => 'Estudios', 'local' => 'Locales', 'oficina' => 'Oficinas'];
$queBusca = $plurales[$f['tipo']] ?? 'Inmuebles';
$titular = $queBusca . ($f['operacion'] !== '' ? ' en ' . mb_strtolower(OPERACIONES[$f['operacion']]) : ' en venta y alquiler');

$titulo = $titular . ' · ' . SITIO_NOMBRE;
$activa = $f['operacion'];
require __DIR__ . '/includes/cabecera.php';

/** Marca la opción elegida en un <select>. */
$sel = fn(string $campo, mixed $valor) => (string) $f[$campo] === (string) $valor ? ' selected' : '';
?>

<div class="container py-8">
  <nav aria-label="Ruta de la página" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a class="breadcrumb-link" href="index.php">Inicio</a></li>
      <li class="breadcrumb-divider" aria-hidden="true"></li>
      <li class="breadcrumb-item"><a class="breadcrumb-link active" href="<?= e(urlCon([])) ?>" aria-current="page"><?= e($titular) ?></a></li>
    </ol>
  </nav>

  <div class="row g-8">
    <!-- ---------- Filtros ---------- -->
    <aside class="lg:col-3">
      <form class="card lg:sticky-top filtros" method="get" action="inmuebles.php" aria-labelledby="tituloFiltros">
        <div class="card-body vstack gap-4">
          <h2 class="fs-lg fw-bold mb-0" id="tituloFiltros"><i class="bi bi-funnel" aria-hidden="true"></i> Filtrar</h2>

          <div class="form-field">
            <label class="form-label" for="fQ">Buscar</label>
            <input class="form-control" type="search" id="fQ" name="q" value="<?= e($f['q']) ?>" placeholder="Calle, referencia…" maxlength="60">
          </div>

          <fieldset>
            <legend class="form-label">Operación</legend>
            <div class="d-flex flex-wrap gap-2">
              <label class="btn-outline theme-primary btn-sm btn-check"><input type="radio" name="operacion" value=""<?= $f['operacion'] === '' ? ' checked' : '' ?>> Todas</label>
              <?php foreach (OPERACIONES as $valor => $texto): ?>
                <label class="btn-outline theme-primary btn-sm btn-check"><input type="radio" name="operacion" value="<?= e($valor) ?>"<?= $f['operacion'] === $valor ? ' checked' : '' ?>> <?= e($texto) ?></label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <div class="form-field">
            <label class="form-label" for="fTipo">Tipo de inmueble</label>
            <select class="form-control" id="fTipo" name="tipo">
              <option value="">Todos</option>
              <?php foreach (TIPOS as $valor => $texto): ?>
                <option value="<?= e($valor) ?>"<?= $sel('tipo', $valor) ?>><?= e($texto) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-field">
            <label class="form-label" for="fZona">Zona</label>
            <select class="form-control" id="fZona" name="zona">
              <option value="">Todas</option>
              <?php foreach ($zonas as $zona): ?>
                <option value="<?= (int) $zona['id'] ?>"<?= $sel('zona', $zona['id']) ?>><?= e($zona['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <fieldset class="row g-2">
            <legend class="form-label">Precio (€)</legend>
            <div class="col-6">
              <label class="visually-hidden" for="fMin">Precio mínimo</label>
              <input class="form-control" type="number" id="fMin" name="precio_min" value="<?= e($f['precio_min']) ?>" min="0" step="50" inputmode="numeric" placeholder="Mín.">
            </div>
            <div class="col-6">
              <label class="visually-hidden" for="fMax">Precio máximo</label>
              <input class="form-control" type="number" id="fMax" name="precio_max" value="<?= e($f['precio_max']) ?>" min="0" step="50" inputmode="numeric" placeholder="Máx.">
            </div>
          </fieldset>

          <fieldset>
            <legend class="form-label">Habitaciones</legend>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach (['' => 'Todas', 1 => '1+', 2 => '2+', 3 => '3+', 4 => '4+'] as $valor => $texto): ?>
                <label class="btn-outline theme-secondary btn-sm btn-check"><input type="radio" name="habitaciones" value="<?= e($valor) ?>"<?= (string) $f['habitaciones'] === (string) $valor ? ' checked' : '' ?>> <?= e($texto) ?></label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <input type="hidden" name="orden" value="<?= e($f['orden']) ?>">
          <button class="btn-solid theme-primary w-100" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Aplicar filtros</button>
          <a class="btn-text theme-secondary w-100" href="inmuebles.php">Quitar filtros</a>
        </div>
      </form>
    </aside>

    <!-- ---------- Resultados ---------- -->
    <div class="lg:col-9">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5">
        <div>
          <h1 class="fs-3xl fw-bold mb-1"><?= e($titular) ?></h1>
          <p class="fg-2 mb-0" role="status">
            <?= $resultado['total'] === 1 ? '1 resultado' : $resultado['total'] . ' resultados' ?>
            <?php if ($totalPaginas > 1): ?> · página <?= $pagina ?> de <?= $totalPaginas ?><?php endif; ?>
          </p>
        </div>
        <form method="get" action="inmuebles.php" class="d-flex align-items-center gap-2" data-autoenviar>
          <?php foreach ($f as $campo => $valor): if ($campo !== 'orden' && $valor !== ''): ?>
            <input type="hidden" name="<?= e($campo) ?>" value="<?= e($valor) ?>">
          <?php endif; endforeach; ?>
          <label class="fs-sm fg-2 text-nowrap" for="orden">Ordenar por</label>
          <select class="form-control form-control-sm" id="orden" name="orden">
            <?php foreach (ORDENES as $valor => $texto): ?>
              <option value="<?= e($valor) ?>"<?= $sel('orden', $valor) ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
          </select>
          <noscript><button class="btn-outline theme-secondary btn-sm" type="submit">Ordenar</button></noscript>
        </form>
      </div>

      <?php if (!$resultado['filas']): ?>
        <div class="text-center py-12 border rounded-5">
          <i class="bi bi-house-x fs-5xl fg-3" aria-hidden="true"></i>
          <p class="fs-xl fw-bold mt-3 mb-1">No hay inmuebles con esos filtros</p>
          <p class="fg-2">Prueba a quitar alguno o a subir el precio máximo.</p>
          <a class="btn-solid theme-primary" href="inmuebles.php">Ver todos los inmuebles</a>
        </div>
      <?php else: ?>
        <div class="row row-cols-1 md:row-cols-2 xl:row-cols-3 g-5">
          <?php foreach ($resultado['filas'] as $i): ?>
            <div class="col"><?php require __DIR__ . '/includes/tarjeta.php'; ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($totalPaginas > 1): ?>
        <nav class="mt-8" aria-label="Páginas de resultados">
          <ul class="pagination flex-wrap justify-content-center">
            <li class="page-item<?= $pagina <= 1 ? ' disabled' : '' ?>">
              <a class="page-link" href="<?= e(urlCon(['pagina' => $pagina - 1])) ?>"<?= $pagina <= 1 ? ' aria-disabled="true" tabindex="-1"' : '' ?>>‹ Anterior</a>
            </li>
            <?php for ($n = 1; $n <= $totalPaginas; $n++): ?>
              <li class="page-item<?= $n === $pagina ? ' active' : '' ?>">
                <a class="page-link" href="<?= e(urlCon(['pagina' => $n])) ?>"<?= $n === $pagina ? ' aria-current="page"' : '' ?>><?= $n ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item<?= $pagina >= $totalPaginas ? ' disabled' : '' ?>">
              <a class="page-link" href="<?= e(urlCon(['pagina' => $pagina + 1])) ?>"<?= $pagina >= $totalPaginas ? ' aria-disabled="true" tabindex="-1"' : '' ?>>Siguiente ›</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/pie.php'; ?>
