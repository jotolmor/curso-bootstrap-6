<?php // Resumen de totales. Espera $carrito = carrito_detalle(). ?>
<div class="card">
  <div class="card-body vstack gap-3 font-tabular-nums">
    <h2 class="fs-lg fw-bold mb-0">Resumen</h2>
    <div class="d-flex justify-content-between"><span>Productos</span><span><?= euros($carrito['productos_cent']) ?></span></div>
    <div class="d-flex justify-content-between"><span>Envío</span><span><?= $carrito['envio_cent'] ? euros($carrito['envio_cent']) : 'Gratis' ?></span></div>
    <div class="d-flex justify-content-between border-top pt-3 fw-bold fs-lg"><span>Total</span><span><?= euros($carrito['total_cent']) ?></span></div>
    <p class="fs-xs fg-3 mb-0">IVA incluido.</p>
  </div>
</div>
