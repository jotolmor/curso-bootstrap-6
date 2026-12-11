<?php
// Tarjeta de producto. Espera una fila $p de la tabla productos.
$agotado = (int) $p['stock'] < 1;
?>
<div class="col">
  <article class="card h-100 overflow-hidden tarjeta-producto">
    <div class="position-relative overflow-hidden foto-zoom">
      <img src="<?= e(imagen_url($p['imagen'])) ?>" width="600" height="600"
           class="card-img-top h-auto ratio-1x1 object-fit-cover" alt="<?= e($p['nombre']) ?> (foto de muestra)" loading="lazy">
      <?php if ($agotado): ?>
        <span class="badge theme-secondary position-absolute top-0 start-0 m-3">Agotado</span>
      <?php elseif ($p['precio_antes_cent']): ?>
        <span class="badge theme-danger position-absolute top-0 start-0 m-3">
          -<?= round(100 - $p['precio_cent'] * 100 / $p['precio_antes_cent']) ?>&nbsp;%
        </span>
      <?php elseif ((int) $p['stock'] <= 5): ?>
        <span class="badge theme-warning position-absolute top-0 start-0 m-3">Últimas unidades</span>
      <?php endif; ?>
    </div>
    <div class="card-body d-flex flex-column">
      <h3 class="fs-lg fw-bold mb-2">
        <!-- stretched-link: toda la tarjeta es clicable -->
        <a class="stretched-link text-decoration-none fg-1" href="producto.php?id=<?= (int) $p['id'] ?>"><?= e($p['nombre']) ?></a>
      </h3>
      <p class="d-flex align-items-baseline gap-2 mb-0 mt-auto">
        <span class="fs-xl fw-bold"><span class="visually-hidden">Precio: </span><?= euros((int) $p['precio_cent']) ?></span>
        <?php if ($p['precio_antes_cent']): ?>
          <s class="fg-3"><span class="visually-hidden">Antes: </span><?= euros((int) $p['precio_antes_cent']) ?></s>
        <?php endif; ?>
      </p>
    </div>
  </article>
</div>
