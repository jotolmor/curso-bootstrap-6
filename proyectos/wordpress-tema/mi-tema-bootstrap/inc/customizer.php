<?php
/**
 * Opciones del Personalizador (Apariencia > Personalizar).
 *
 * @package Mi_Tema_Bootstrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campos de texto: id => [ sección, etiqueta, tipo, valor por defecto ].
 *
 * @return array
 */
function mtb_campos() {
	return array(
		'hero_etiqueta'      => array( 'mtb_hero', __( 'Etiqueta pequeña', 'mi-tema-bootstrap' ), 'text', __( 'Horneado cada mañana', 'mi-tema-bootstrap' ) ),
		'hero_titulo'        => array( 'mtb_hero', __( 'Título', 'mi-tema-bootstrap' ), 'text', __( 'Pan de verdad, sin prisas', 'mi-tema-bootstrap' ) ),
		'hero_texto'         => array( 'mtb_hero', __( 'Texto', 'mi-tema-bootstrap' ), 'textarea', __( 'Masa madre propia, harinas de molino y 24 horas de reposo. Así de sencillo y así de lento.', 'mi-tema-bootstrap' ) ),
		'hero_boton'         => array( 'mtb_hero', __( 'Texto del botón', 'mi-tema-bootstrap' ), 'text', __( 'Hacer un encargo', 'mi-tema-bootstrap' ) ),
		'contacto_direccion' => array( 'mtb_contacto', __( 'Dirección', 'mi-tema-bootstrap' ), 'text', 'Calle del Horno, 12 · Villaejemplo' ),
		'contacto_telefono'  => array( 'mtb_contacto', __( 'Teléfono', 'mi-tema-bootstrap' ), 'text', '900 000 000' ),
		'contacto_email'     => array( 'mtb_contacto', __( 'Correo', 'mi-tema-bootstrap' ), 'email', 'hola@example.com' ),
		'contacto_horario'   => array( 'mtb_contacto', __( 'Horario', 'mi-tema-bootstrap' ), 'text', __( 'Martes a domingo, de 7:30 a 14:30', 'mi-tema-bootstrap' ) ),
		'contacto_shortcode' => array( 'mtb_contacto', __( 'Shortcode de tu plugin de formularios (opcional)', 'mi-tema-bootstrap' ), 'text', '' ),
	);
}

/**
 * Devuelve una opción del tema o su valor por defecto.
 *
 * @param string $id Identificador del campo.
 * @return string
 */
function mtb_opcion( $id ) {
	$campos  = mtb_campos();
	$defecto = isset( $campos[ $id ] ) ? $campos[ $id ][3] : '';
	return get_theme_mod( $id, $defecto );
}

/**
 * Registra secciones, ajustes y controles.
 *
 * @param WP_Customize_Manager $wp_customize Gestor del Personalizador.
 */
function mtb_customize( $wp_customize ) {
	$wp_customize->add_section( 'mtb_hero', array( 'title' => __( 'Portada: cabecera grande', 'mi-tema-bootstrap' ) ) );
	$wp_customize->add_section( 'mtb_galeria', array( 'title' => __( 'Portada: galería', 'mi-tema-bootstrap' ) ) );
	$wp_customize->add_section( 'mtb_contacto', array( 'title' => __( 'Datos de contacto', 'mi-tema-bootstrap' ) ) );

	$limpiadores = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
	);

	foreach ( mtb_campos() as $id => $campo ) {
		list( $seccion, $etiqueta, $tipo, $defecto ) = $campo;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defecto,
				'sanitize_callback' => $limpiadores[ $tipo ],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $etiqueta,
				'section' => $seccion,
				'type'    => $tipo,
			)
		);
	}

	// Imágenes: guardamos el ID del adjunto para tener srcset automático.
	$imagenes = array( 'hero_imagen' => array( 'mtb_hero', __( 'Imagen principal', 'mi-tema-bootstrap' ) ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		/* translators: %d: número de foto. */
		$imagenes[ "galeria_$i" ] = array( 'mtb_galeria', sprintf( __( 'Foto %d', 'mi-tema-bootstrap' ), $i ) );
	}

	foreach ( $imagenes as $id => $imagen ) {
		$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$id,
				array(
					'label'     => $imagen[1],
					'section'   => $imagen[0],
					'mime_type' => 'image',
				)
			)
		);
	}
}
add_action( 'customize_register', 'mtb_customize' );
