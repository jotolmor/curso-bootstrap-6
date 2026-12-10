<?php
// Tarjeta de una noticia. Se usa en la portada y en el listado.
// Necesita la variable $noticia (slug, titulo, resumen, imagen, publicada_en, categoria).
?>
            <article class="card h-100 tarjeta-elevable">
              <img class="card-img-top ratio-16x9 object-fit-cover" src="https://picsum.photos/seed/<?= e($noticia['imagen']) ?>/640/360" width="640" height="360" loading="lazy" alt="">
              <div class="card-body d-flex flex-column">
                <p class="d-flex flex-wrap gap-2 align-items-center fs-sm fg-3 mb-2">
                  <span class="badge badge-subtle theme-primary"><?= e($noticia['categoria']) ?></span>
                  <time datetime="<?= e(date('Y-m-d', strtotime($noticia['publicada_en']))) ?>"><?= e(fecha_larga($noticia['publicada_en'])) ?></time>
                </p>
                <h3 class="fs-lg fw-bold">
                  <a class="stretched-link enlace-tarjeta" href="<?= e(url('noticia.php', ['slug' => $noticia['slug']])) ?>"><?= e($noticia['titulo']) ?></a>
                </h3>
                <p class="fg-2 mb-0"><?= e($noticia['resumen']) ?></p>
              </div>
            </article>
