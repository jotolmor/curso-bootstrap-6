<?php
/**
 * Portada: galería (6 fotos elegidas en el Personalizador).
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_clases = 'w-100 ratio-4x3 object-fit-cover rounded-5';
?>
<section class="py-12 bg-1" id="galeria" aria-labelledby="titulo-galeria">
	<div class="container">
		<h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-galeria"><?php esc_html_e( 'Del horno a tu mesa', 'mi-tema-bootstrap' ); ?></h2>
		<div class="row g-3">
			<?php for ( $mtb_i = 1; $mtb_i <= 6; $mtb_i++ ) : ?>
				<div class="col-6 md:col-4">
					<?php
					$mtb_id = (int) get_theme_mod( "galeria_$mtb_i" );
					if ( $mtb_id ) {
						echo wp_get_attachment_image( $mtb_id, 'medium_large', false, array( 'class' => $mtb_clases ) );
					} else {
						/* translators: %d: número de foto. */
						$mtb_alt = sprintf( __( 'Foto de ejemplo %d', 'mi-tema-bootstrap' ), $mtb_i );
						printf(
							'<img class="%1$s" src="%2$s" width="600" height="450" loading="lazy" alt="%3$s">',
							esc_attr( $mtb_clases ),
							esc_url( "https://picsum.photos/seed/pan$mtb_i/600/450" ),
							esc_attr( $mtb_alt )
						);
					}
					?>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
