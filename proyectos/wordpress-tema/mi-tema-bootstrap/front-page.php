<?php
/**
 * Portada: las secciones de la web de La Espiga.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();

get_template_part( 'template-parts/portada/hero' );
get_template_part( 'template-parts/portada/servicios' );

// Si la portada es una página fija y tiene texto, lo mostramos.
if ( 'page' === get_option( 'show_on_front' ) ) {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_the_content() ) ) {
			echo '<div class="container py-8 entry-content">';
			the_content();
			echo '</div>';
		}
	}
} elseif ( have_posts() ) {
	// Si la portada muestra las últimas entradas, que no desaparezcan.
	echo '<div class="container py-12"><h2 class="fs-3xl fw-bold mb-8">' . esc_html__( 'Noticias', 'mi-tema-bootstrap' ) . '</h2>';
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content', 'resumen' );
	}
	mtb_paginacion();
	echo '</div>';
}

get_template_part( 'template-parts/portada/galeria' );
get_template_part( 'template-parts/portada/faq' );
get_template_part( 'template-parts/portada/contacto' );

get_footer();
