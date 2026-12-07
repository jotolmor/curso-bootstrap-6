<?php
/**
 * Cabecera: desde <!doctype> hasta la apertura de <main>.
 *
 * @package Mi_Tema_Bootstrap
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="visually-hidden-focusable btn-solid theme-inverse m-2" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'mi-tema-bootstrap' ); ?></a>

<header class="sticky-top border-bottom cabecera-sitio">
	<nav class="navbar lg:navbar-expand" aria-label="<?php esc_attr_e( 'Principal', 'mi-tema-bootstrap' ); ?>">
		<div class="container gap-2">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="navbar-brand fw-bold fs-xl" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>

			<dialog class="drawer drawer-end" id="menuPrincipal" aria-label="<?php esc_attr_e( 'Menú', 'mi-tema-bootstrap' ); ?>">
				<div class="drawer-header">
					<h2 class="drawer-title fs-lg"><?php esc_html_e( 'Menú', 'mi-tema-bootstrap' ); ?></h2>
					<button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php esc_attr_e( 'Cerrar', 'mi-tema-bootstrap' ); ?>"></button>
				</div>
				<div class="drawer-body">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'principal',
							'container'      => false,
							'menu_class'     => 'nav navbar-nav ms-auto',
							'depth'          => 1,
							'fallback_cb'    => 'mtb_menu_por_defecto',
						)
					);
					?>
				</div>
			</dialog>

			<button class="btn-icon navbar-toggler ms-auto" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-label="<?php esc_attr_e( 'Abrir menú', 'mi-tema-bootstrap' ); ?>">
				<span class="navbar-toggler-icon" aria-hidden="true"></span>
			</button>
		</div>
	</nav>
</header>

<main id="contenido">
