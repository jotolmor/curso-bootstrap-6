<?php
/**
 * Funciones de ayuda para las plantillas.
 *
 * @package Mi_Tema_Bootstrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Páginas hijas de la página con ese "slug". Las usamos como lista editable.
 *
 * @param string $slug Slug de la página madre.
 * @return WP_Post[]
 */
function mtb_hijas( $slug ) {
	$madre = get_page_by_path( $slug );
	if ( ! $madre ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'   => 'page',
			'post_parent' => $madre->ID,
			'numberposts' => 12,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
		)
	);
}

/**
 * Paginación de listados con las clases de Bootstrap.
 */
function mtb_paginacion() {
	$enlaces = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => __( 'Anterior', 'mi-tema-bootstrap' ),
			'next_text' => __( 'Siguiente', 'mi-tema-bootstrap' ),
		)
	);
	if ( empty( $enlaces ) ) {
		return;
	}

	echo '<nav aria-label="' . esc_attr__( 'Paginación', 'mi-tema-bootstrap' ) . '"><ul class="pagination flex-wrap">';
	foreach ( $enlaces as $enlace ) {
		$etiqueta = new WP_HTML_Tag_Processor( $enlace );
		$activa   = false;
		if ( $etiqueta->next_tag() ) {
			$activa = $etiqueta->has_class( 'current' );
			$etiqueta->add_class( 'page-link' );
		}
		printf(
			'<li class="page-item%1$s">%2$s</li>',
			$activa ? ' active' : '',
			wp_kses_post( $etiqueta->get_updated_html() )
		);
	}
	echo '</ul></nav>';
}
