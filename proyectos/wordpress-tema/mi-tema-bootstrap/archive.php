<?php
/**
 * Archivos: categorías, etiquetas, autor y fecha.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();
?>
<div class="container py-12">
	<div class="row g-8">
		<div class="lg:col-8">
			<?php
			the_archive_title( '<h1 class="fs-4xl fw-bold">', '</h1>' );
			the_archive_description( '<div class="fg-2 mb-8">', '</div>' );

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
