<?php
/**
 * Contenido completo de una entrada o página.
 *
 * @package Mi_Tema_Bootstrap
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8' ); ?>>
	<header class="mb-5">
		<?php the_title( '<h1 class="fs-4xl fw-bold">', '</h1>' ); ?>
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="fg-3 mb-0">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				· <?php echo esc_html( get_the_author() ); ?>
			</p>
		<?php endif; ?>
	</header>

	<?php
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-7 mb-5' ) );
	}
	?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages();
		?>
	</div>

	<?php the_tags( '<p class="fg-3">', ', ', '</p>' ); ?>
</article>
