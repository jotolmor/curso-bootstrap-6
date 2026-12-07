<?php
/**
 * Pie: cierra <main>, pinta el pie y cierra el documento.
 *
 * @package Mi_Tema_Bootstrap
 */

?>
</main>

<footer class="py-8 border-top">
	<div class="container">
		<?php if ( is_active_sidebar( 'pie' ) ) : ?>
			<div class="mb-5"><?php dynamic_sidebar( 'pie' ); ?></div>
		<?php endif; ?>

		<div class="d-flex flex-column md:flex-row justify-content-between gap-3">
			<p class="mb-0 fg-2">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
			<?php if ( has_nav_menu( 'pie' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Pie', 'mi-tema-bootstrap' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'pie',
							'container'      => false,
							'menu_class'     => 'nav',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
