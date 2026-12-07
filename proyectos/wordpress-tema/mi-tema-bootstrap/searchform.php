<?php
/**
 * Formulario de búsqueda.
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_id = wp_unique_id( 'buscar-' );
?>
<form role="search" method="get" class="d-flex justify-content-center gap-2 my-3" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $mtb_id ); ?>"><?php esc_html_e( 'Buscar', 'mi-tema-bootstrap' ); ?></label>
	<input class="form-control w-auto" type="search" id="<?php echo esc_attr( $mtb_id ); ?>" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e( 'Buscar…', 'mi-tema-bootstrap' ); ?>">
	<button class="btn-solid theme-primary" type="submit"><?php esc_html_e( 'Buscar', 'mi-tema-bootstrap' ); ?></button>
</form>
