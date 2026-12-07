<?php
/**
 * Portada: preguntas frecuentes (páginas hijas de "preguntas-frecuentes").
 * Título = pregunta. Contenido = respuesta.
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_preguntas = array();

foreach ( mtb_hijas( 'preguntas-frecuentes' ) as $mtb_pagina ) {
	$mtb_preguntas[] = array(
		get_the_title( $mtb_pagina ),
		apply_filters( 'the_content', $mtb_pagina->post_content ),
	);
}

if ( ! $mtb_preguntas ) {
	$mtb_preguntas = array(
		array( __( '¿Hacéis pan sin gluten?', 'mi-tema-bootstrap' ), esc_html__( 'No. No podemos garantizar que no haya contaminación en el obrador.', 'mi-tema-bootstrap' ) ),
		array( __( '¿Cómo encargo una tarta?', 'mi-tema-bootstrap' ), esc_html__( 'Con el formulario de contacto o por teléfono, 48 horas antes.', 'mi-tema-bootstrap' ) ),
		array( __( '¿Repartís a domicilio?', 'mi-tema-bootstrap' ), esc_html__( 'De momento solo recogida en tienda.', 'mi-tema-bootstrap' ) ),
	);
}
?>
<section class="py-12" id="preguntas" aria-labelledby="titulo-preguntas">
	<div class="container">
		<div class="row justify-content-center">
			<div class="lg:col-8">
				<h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-preguntas"><?php esc_html_e( 'Preguntas frecuentes', 'mi-tema-bootstrap' ); ?></h2>
				<div class="accordion">
					<?php foreach ( $mtb_preguntas as $mtb_i => $mtb_pregunta ) : ?>
						<details class="accordion-item" name="faq"<?php echo 0 === $mtb_i ? ' open' : ''; ?>>
							<summary class="accordion-header"><?php echo wp_kses_post( $mtb_pregunta[0] ); ?></summary>
							<div class="accordion-body entry-content"><?php echo wp_kses_post( $mtb_pregunta[1] ); ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
