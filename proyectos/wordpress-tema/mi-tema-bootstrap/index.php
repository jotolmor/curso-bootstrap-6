<?php
/**
 * Plantilla de reserva y listado del blog.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();
?>
<div class="container py-12">
	<div class="row g-8">
		<div class="lg:col-8">
			<h1 class="fs-4xl fw-bold mb-8">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Últimas entradas', 'mi-tema-bootstrap' );
				}
				?>
			</h1>
			<?php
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
