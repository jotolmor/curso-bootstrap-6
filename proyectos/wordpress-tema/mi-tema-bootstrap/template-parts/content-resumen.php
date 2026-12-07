<?php
/**
 * Resumen para listados.
 *
 * @package Mi_Tema_Bootstrap
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card mb-5' ); ?>>
	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top' ) );
	}
	?>
	<div class="card-body">
		<?php the_title( '<h2 class="fs-2xl fw-bold"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<p class="fg-3 mb-2"><?php echo esc_html( get_the_date() ); ?></p>
		<?php the_excerpt(); ?>
	</div>
</article>
