<?php
/**
 * Entrada individual del blog.
 *
 * @package Mi_Tema_Bootstrap
 */

get_header();
?>
<div class="container py-12">
	<div class="row justify-content-center">
		<div class="lg:col-8">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content' );

				the_post_navigation(
					array(
						'prev_text' => '&larr; %title',
						'next_text' => '%title &rarr;',
					)
				);

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			}
			?>
		</div>
	</div>
</div>
<?php
get_footer();
