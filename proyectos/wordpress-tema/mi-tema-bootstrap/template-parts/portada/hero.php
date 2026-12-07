<?php
/**
 * Portada: hero.
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_imagen = (int) get_theme_mod( 'hero_imagen' );
?>
<section class="hero py-12" id="inicio" aria-labelledby="titulo-hero">
	<div class="container py-8">
		<div class="row g-8 align-items-center">
			<div class="lg:col-6">
				<p class="badge badge-subtle theme-primary mb-3"><?php echo esc_html( mtb_opcion( 'hero_etiqueta' ) ); ?></p>
				<h1 class="fs-5xl fw-bold lh-1 mb-4" id="titulo-hero"><?php echo esc_html( mtb_opcion( 'hero_titulo' ) ); ?></h1>
				<p class="fs-lg fg-2 mb-5"><?php echo esc_html( mtb_opcion( 'hero_texto' ) ); ?></p>
				<div class="d-flex flex-wrap gap-3">
					<a class="btn-solid theme-primary btn-lg" href="#contacto"><?php echo esc_html( mtb_opcion( 'hero_boton' ) ); ?></a>
					<a class="btn-outline theme-secondary btn-lg" href="#servicios"><?php esc_html_e( 'Qué hacemos', 'mi-tema-bootstrap' ); ?></a>
				</div>
			</div>
			<div class="lg:col-6">
				<?php
				if ( $mtb_imagen ) {
					echo wp_get_attachment_image(
						$mtb_imagen,
						'large',
						false,
						array(
							'class'         => 'img-fluid rounded-7 shadow-lg',
							'fetchpriority' => 'high',
							'loading'       => 'eager',
						)
					);
				} else {
					?>
					<img class="img-fluid rounded-7 shadow-lg" src="<?php echo esc_url( 'https://picsum.photos/seed/panaderia/800/600' ); ?>" width="800" height="600" alt="<?php esc_attr_e( 'Imagen de ejemplo', 'mi-tema-bootstrap' ); ?>">
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>
