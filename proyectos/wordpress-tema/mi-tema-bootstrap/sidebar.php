<?php
/**
 * Barra lateral.
 *
 * @package Mi_Tema_Bootstrap
 */

if ( ! is_active_sidebar( 'barra-lateral' ) ) {
	return;
}
?>
<aside class="lg:col-4" aria-label="<?php esc_attr_e( 'Barra lateral', 'mi-tema-bootstrap' ); ?>">
	<?php dynamic_sidebar( 'barra-lateral' ); ?>
</aside>
