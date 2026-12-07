<?php
/**
 * Funciones del tema Mi Tema Bootstrap.
 *
 * @package Mi_Tema_Bootstrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Nadie debe abrir este archivo directamente.
}

define( 'MTB_VERSION', '1.0.0' );
define( 'MTB_BS_CSS', 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css' );
define( 'MTB_BS_CSS_SRI', 'sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ' );
define( 'MTB_BS_JS', 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js' );
define( 'MTB_BS_JS_SRI', 'sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+' );

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/menus.php';
require get_template_directory() . '/inc/plantillas.php';

/**
 * Capacidades del tema y menús.
 */
function mtb_setup() {
	load_theme_textdomain( 'mi-tema-bootstrap', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_post_type_support( 'page', 'excerpt' ); // Resumen editable en las tarjetas de servicios.
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'principal' => __( 'Menú principal', 'mi-tema-bootstrap' ),
			'pie'       => __( 'Menú del pie', 'mi-tema-bootstrap' ),
		)
	);
}
add_action( 'after_setup_theme', 'mtb_setup' );

/**
 * Zonas de widgets.
 */
function mtb_widgets() {
	$comun = array(
		'before_widget' => '<section id="%1$s" class="widget mb-5 %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="fs-lg fw-bold">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$comun,
			array(
				'name' => __( 'Barra lateral del blog', 'mi-tema-bootstrap' ),
				'id'   => 'barra-lateral',
			)
		)
	);
	register_sidebar(
		array_merge(
			$comun,
			array(
				'name' => __( 'Pie de página', 'mi-tema-bootstrap' ),
				'id'   => 'pie',
			)
		)
	);
}
add_action( 'widgets_init', 'mtb_widgets' );

/**
 * Estilos y scripts.
 */
function mtb_assets() {
	// null = no añadir ?ver= a la URL del CDN (la versión ya va en la ruta).
	wp_enqueue_style( 'mtb-bootstrap', MTB_BS_CSS, array(), null );
	wp_enqueue_style(
		'mtb-estilos',
		get_theme_file_uri( 'assets/css/estilos.css' ),
		array( 'mtb-bootstrap' ),
		MTB_VERSION
	);

	// El bundle de Bootstrap 6 es un módulo ES: necesita type="module" (WordPress 6.5+).
	wp_enqueue_script_module( 'mtb-bootstrap', MTB_BS_JS, array(), null );
	wp_enqueue_script_module( 'mtb-main', get_theme_file_uri( 'assets/js/main.js' ), array(), MTB_VERSION );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mtb_assets' );

/**
 * Añade integrity y crossorigin a la hoja de estilos del CDN.
 *
 * @param string $html   Etiqueta <link>.
 * @param string $handle Identificador del estilo.
 * @return string
 */
function mtb_sri_css( $html, $handle ) {
	if ( 'mtb-bootstrap' !== $handle ) {
		return $html;
	}
	$etiqueta = new WP_HTML_Tag_Processor( $html );
	if ( $etiqueta->next_tag( 'link' ) ) {
		$etiqueta->set_attribute( 'integrity', MTB_BS_CSS_SRI );
		$etiqueta->set_attribute( 'crossorigin', 'anonymous' );
	}
	return $etiqueta->get_updated_html();
}
add_filter( 'style_loader_tag', 'mtb_sri_css', 10, 2 );

/**
 * Lo mismo para el módulo de JavaScript. WordPress le pone id="{id}-js-module".
 *
 * @param array $atributos Atributos de la etiqueta <script>.
 * @return array
 */
function mtb_sri_js( $atributos ) {
	if ( isset( $atributos['id'] ) && 'mtb-bootstrap-js-module' === $atributos['id'] ) {
		$atributos['integrity']   = MTB_BS_JS_SRI;
		$atributos['crossorigin'] = 'anonymous';
	}
	return $atributos;
}
add_filter( 'wp_script_attributes', 'mtb_sri_js' );
