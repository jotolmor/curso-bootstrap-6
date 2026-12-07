<?php
/**
 * Portada: contacto.
 * El formulario de ejemplo NO envía nada. Para uno real, usa un plugin
 * y pega su shortcode en el Personalizador.
 *
 * @package Mi_Tema_Bootstrap
 */

$mtb_telefono  = mtb_opcion( 'contacto_telefono' );
$mtb_email     = mtb_opcion( 'contacto_email' );
$mtb_shortcode = mtb_opcion( 'contacto_shortcode' );
?>
<section class="py-12 bg-1" id="contacto" aria-labelledby="titulo-contacto">
	<div class="container">
		<h2 class="fs-3xl fw-bold mb-8" id="titulo-contacto"><?php esc_html_e( 'Contacto', 'mi-tema-bootstrap' ); ?></h2>
		<div class="row g-8">
			<div class="md:col-5">
				<address>
					<p>📍 <?php echo esc_html( mtb_opcion( 'contacto_direccion' ) ); ?></p>
					<p>📞 <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mtb_telefono ) ); ?>"><?php echo esc_html( $mtb_telefono ); ?></a></p>
					<p>✉️ <a href="<?php echo esc_url( 'mailto:' . $mtb_email ); ?>"><?php echo esc_html( antispambot( $mtb_email ) ); ?></a></p>
					<p>🕒 <?php echo esc_html( mtb_opcion( 'contacto_horario' ) ); ?></p>
				</address>
			</div>
			<div class="md:col-7">
				<?php if ( $mtb_shortcode ) : ?>
					<?php echo do_shortcode( $mtb_shortcode ); ?>
				<?php else : ?>
					<form class="vstack gap-4" id="formContacto" data-bs-validate novalidate>
						<div class="form-field">
							<label class="form-label" for="nombre"><?php esc_html_e( 'Nombre', 'mi-tema-bootstrap' ); ?></label>
							<input class="form-control" id="nombre" autocomplete="name" required>
							<div class="invalid-feedback"><?php esc_html_e( 'Dinos cómo te llamas.', 'mi-tema-bootstrap' ); ?></div>
						</div>
						<div class="form-field">
							<label class="form-label" for="email"><?php esc_html_e( 'Correo', 'mi-tema-bootstrap' ); ?></label>
							<input class="form-control" type="email" id="email" autocomplete="email" required>
							<div class="invalid-feedback"><?php esc_html_e( 'Escribe un correo válido.', 'mi-tema-bootstrap' ); ?></div>
						</div>
						<div class="form-field">
							<label class="form-label" for="mensaje"><?php esc_html_e( 'Mensaje', 'mi-tema-bootstrap' ); ?></label>
							<textarea class="form-control" id="mensaje" rows="4" required></textarea>
							<div class="invalid-feedback"><?php esc_html_e( 'Cuéntanos qué necesitas.', 'mi-tema-bootstrap' ); ?></div>
						</div>
						<div><button class="btn-solid theme-primary" type="submit"><?php esc_html_e( 'Enviar mensaje', 'mi-tema-bootstrap' ); ?></button></div>
						<p class="mb-0 fg-success fw-semibold" id="avisoContacto" role="status" data-mensaje="<?php esc_attr_e( '¡Gracias! (Demostración: no se ha enviado nada).', 'mi-tema-bootstrap' ); ?>"></p>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
