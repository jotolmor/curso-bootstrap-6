<?php
/**
 * Resultados de búsqueda.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();
?>
<div class="container py-12">
	<div class="row g-8">
		<div class="lg:col-8">
			<h1 class="fs-4xl fw-bold mb-5">
				<?php
				/* translators: %s: texto buscado. */
				printf( esc_html__( 'Resultados para: %s', 'mi-tema-bootstrap' ), esc_html( get_search_query( false ) ) );
				?>
			</h1>
			<?php
			get_search_form();

			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content', 'resumen' );
				}
				mtb_paginacion();
			} else {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
