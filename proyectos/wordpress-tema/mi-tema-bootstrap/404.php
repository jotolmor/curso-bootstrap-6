<?php
/**
 * Página no encontrada.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();
?>
<div class="container py-12 text-center">
	<p class="fs-6xl mb-2" aria-hidden="true">🥨</p>
	<h1 class="fs-4xl fw-bold"><?php esc_html_e( 'Esta página se nos ha quemado', 'mi-tema-bootstrap' ); ?></h1>
	<p class="fg-2"><?php esc_html_e( 'Error 404: la dirección no existe.', 'mi-tema-bootstrap' ); ?></p>
	<?php get_search_form(); ?>
	<a class="btn-solid theme-primary mt-5" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'mi-tema-bootstrap' ); ?></a>
</div>
<?php
get_footer();
