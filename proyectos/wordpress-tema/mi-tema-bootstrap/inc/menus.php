<?php
/**
 * Clases de Bootstrap para los menús (con filtros, sin Walker).
 * Los dos menús son de un solo nivel (depth 1).
 *
 * @package Mi_Tema_Bootstrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Es un menú de nuestro tema? (Así no tocamos los menús de los widgets.)
 *
 * @param object $args Argumentos de wp_nav_menu().
 * @return bool
 */
function mtb_es_menu_del_tema( $args ) {
	return isset( $args->theme_location ) && in_array( $args->theme_location, array( 'principal', 'pie' ), true );
}

/**
 * Añade .nav-item a cada <li>.
 *
 * @param string[] $clases Clases del <li>.
 * @param WP_Post  $item   Elemento del menú.
 * @param stdClass $args   Argumentos.
 * @return string[]
 */
function mtb_clases_li( $clases, $item, $args ) {
	if ( mtb_es_menu_del_tema( $args ) ) {
		$clases[] = 'nav-item';
	}
	return $clases;
}
add_filter( 'nav_menu_css_class', 'mtb_clases_li', 10, 3 );

/**
 * Añade .nav-link (y .active) a cada <a>.
 *
 * @param array    $atts Atributos del enlace.
 * @param WP_Post  $item Elemento del menú.
 * @param stdClass $args Argumentos.
 * @return array
 */
function mtb_atributos_enlace( $atts, $item, $args ) {
	if ( ! mtb_es_menu_del_tema( $args ) ) {
		return $atts;
	}
	$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] : '' ) . ' nav-link' );

	// Los enlaces a anclas (#servicios) no deben aparecer todos como "página actual".
	if ( false !== strpos( (string) $item->url, '#' ) ) {
		unset( $atts['aria-current'] );
	} elseif ( $item->current ) {
		$atts['class'] .= ' active';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'mtb_atributos_enlace', 10, 3 );

/**
 * Lo que se ve si todavía no has creado un menú.
 *
 * @param array $args Argumentos de wp_nav_menu().
 */
function mtb_menu_por_defecto( $args ) {
	$enlaces = array(
		'servicios' => __( 'Servicios', 'mi-tema-bootstrap' ),
		'galeria'   => __( 'Galería', 'mi-tema-bootstrap' ),
		'preguntas' => __( 'Preguntas', 'mi-tema-bootstrap' ),
		'contacto'  => __( 'Contacto', 'mi-tema-bootstrap' ),
	);

	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $enlaces as $ancla => $texto ) {
		printf(
			'<li class="nav-item"><a class="nav-link" href="%1$s">%2$s</a></li>',
			esc_url( home_url( '/#' . $ancla ) ),
			esc_html( $texto )
		);
	}
	echo '</ul>';
}
