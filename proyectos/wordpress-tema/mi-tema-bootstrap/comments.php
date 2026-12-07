<?php
/**
 * Comentarios.
 *
 * @package Mi_Tema_Bootstrap
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="mt-8">
	<?php if ( have_comments() ) : ?>
		<h2 class="fs-2xl fw-bold">
			<?php
			printf(
				/* translators: %s: número de comentarios. */
				esc_html( _n( '%s comentario', '%s comentarios', get_comments_number(), 'mi-tema-bootstrap' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="list-unstyled">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() ) {
		echo '<p class="fg-3">' . esc_html__( 'Los comentarios están cerrados.', 'mi-tema-bootstrap' ) . '</p>';
	}

	comment_form(
		array(
			'class_submit'  => 'btn-solid theme-primary',
			'comment_field' => '<p class="form-field"><label class="form-label" for="comment">' . esc_html__( 'Comentario', 'mi-tema-bootstrap' ) . '</label><textarea class="form-control" id="comment" name="comment" rows="5" required></textarea></p>',
		)
	);
	?>
</section>
