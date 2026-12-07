<?php
/**
 * Portada: servicios. Salen de las páginas hijas de la página "servicios".
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_servicios = array();

foreach ( mtb_hijas( 'servicios' ) as $mtb_pagina ) {
	$mtb_servicios[] = array(
		'icono'  => get_post_meta( $mtb_pagina->ID, 'icono', true ), // Campo personalizado.
		'titulo' => get_the_title( $mtb_pagina ),
		'texto'  => get_the_excerpt( $mtb_pagina ),
		'url'    => get_permalink( $mtb_pagina ),
	);
}

// Contenido de ejemplo mientras no hayas creado las páginas.
if ( ! $mtb_servicios ) {
	$mtb_servicios = array(
		array( 'icono' => '🍞', 'titulo' => __( 'Pan de masa madre', 'mi-tema-bootstrap' ), 'texto' => __( 'Hogazas de trigo, centeno y espelta con corteza crujiente.', 'mi-tema-bootstrap' ), 'url' => '' ),
		array( 'icono' => '🥐', 'titulo' => __( 'Bollería casera', 'mi-tema-bootstrap' ), 'texto' => __( 'Cruasanes de mantequilla y ensaimadas, hechos a mano.', 'mi-tema-bootstrap' ), 'url' => '' ),
		array( 'icono' => '🎂', 'titulo' => __( 'Tartas por encargo', 'mi-tema-bootstrap' ), 'texto' => __( 'Para cumpleaños y celebraciones. Avísanos con 48 horas.', 'mi-tema-bootstrap' ), 'url' => '' ),
	);
}
?>
<section class="py-12" id="servicios" aria-labelledby="titulo-servicios">
	<div class="container">
		<h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-servicios"><?php esc_html_e( 'Qué hacemos', 'mi-tema-bootstrap' ); ?></h2>
		<div class="row g-5">
			<?php foreach ( $mtb_servicios as $mtb_servicio ) : ?>
				<div class="md:col-4">
					<article class="card h-100">
						<div class="card-body">
							<?php if ( $mtb_servicio['icono'] ) : ?>
								<p class="fs-4xl mb-2" aria-hidden="true"><?php echo esc_html( $mtb_servicio['icono'] ); ?></p>
							<?php endif; ?>
							<h3 class="fs-xl fw-bold">
								<?php if ( $mtb_servicio['url'] ) : ?>
									<a href="<?php echo esc_url( $mtb_servicio['url'] ); ?>"><?php echo wp_kses_post( $mtb_servicio['titulo'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $mtb_servicio['titulo'] ); ?>
								<?php endif; ?>
							</h3>
							<p class="fg-2 mb-0"><?php echo esc_html( $mtb_servicio['texto'] ); ?></p>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
