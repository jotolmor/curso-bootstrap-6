<?php
/* =========================================================
   tarjeta.php: la tarjeta de un inmueble en los listados.
   Necesita la variable $i con una fila de buscarInmuebles().
   ========================================================= */
?>
<article class="card h-100 overflow-hidden tarjeta-inmueble">
  <div class="position-relative">
    <img src="<?= e(urlFoto($i['foto'])) ?>" width="600" height="450" class="card-img-top w-100 h-auto ratio-4x3 object-fit-cover" alt="" loading="lazy">
    <span class="badge <?= $i['operacion'] === 'venta' ? 'theme-primary' : 'theme-success' ?> position-absolute top-0 start-0 m-3"><?= e(OPERACIONES[$i['operacion']]) ?></span>
  </div>
  <div class="card-body d-flex flex-column">
    <p class="fs-2xl fw-bold mb-1 font-tabular-nums"><?= e(precio($i['precio'], $i['operacion'])) ?></p>
    <h3 class="fs-lg fw-semibold mb-1">
      <a class="stretched-link fg-1 text-decoration-none" href="<?= RAIZ ?>inmueble.php?id=<?= (int) $i['id'] ?>"><?= e($i['titulo']) ?></a>
    </h3>
    <p class="fs-sm fg-2 mb-3"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($i['zona']) ?> · <?= e(TIPOS[$i['tipo']]) ?></p>
    <ul class="list-unstyled d-flex flex-wrap gap-4 fs-sm fg-2 mb-0 mt-auto pt-3 border-top">
      <li><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i> <?= (int) $i['superficie'] ?> m²</li>
      <?php if ($i['habitaciones'] > 0): ?>
        <li><i class="bi bi-door-open" aria-hidden="true"></i> <?= (int) $i['habitaciones'] ?> hab.</li>
      <?php endif; ?>
      <li><i class="bi bi-droplet" aria-hidden="true"></i> <?= (int) $i['banos'] ?> <?= $i['banos'] == 1 ? 'baño' : 'baños' ?></li>
    </ul>
  </div>
</article>
