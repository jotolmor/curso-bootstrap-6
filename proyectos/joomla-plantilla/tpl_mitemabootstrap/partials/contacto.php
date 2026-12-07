<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

// Formulario de DEMOSTRACIÓN: media/js/main.js lo valida, pero no envía nada.
?>
    <section class="py-12 bg-1" id="contacto" aria-labelledby="titulo-contacto">
      <div class="container">
        <h2 class="fs-3xl fw-bold mb-8" id="titulo-contacto">Contacto</h2>
        <div class="row g-8">
          <div class="md:col-5">
            <address>
              <p>📍 Calle del Horno, 12 · Villaejemplo</p>
              <p>📞 <a href="tel:900000000">900 000 000</a></p>
              <p>✉️ <a href="mailto:hola@example.com">hola@example.com</a></p>
              <p>🕒 Martes a domingo, de 7:30 a 14:30</p>
            </address>
          </div>
          <div class="md:col-7">
            <!-- Demostración: no envía nada. Ver js/main.js -->
            <form class="vstack gap-4" id="formContacto" data-bs-validate novalidate>
              <div class="form-field">
                <label class="form-label" for="nombre">Nombre</label>
                <input class="form-control" id="nombre" name="nombre" autocomplete="name" required>
                <div class="invalid-feedback">Dinos cómo te llamas.</div>
              </div>
              <div class="form-field">
                <label class="form-label" for="email">Correo</label>
                <input class="form-control" type="email" id="email" name="email" autocomplete="email" required>
                <div class="invalid-feedback">Escribe un correo válido.</div>
              </div>
              <div class="form-field">
                <label class="form-label" for="mensaje">Mensaje</label>
                <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required></textarea>
                <div class="invalid-feedback">Cuéntanos qué necesitas.</div>
              </div>
              <div><button class="btn-solid theme-primary" type="submit">Enviar mensaje</button></div>
              <p class="mb-0 fg-success fw-semibold" id="avisoContacto" role="status" data-mensaje="<?php echo htmlspecialchars(Text::_('TPL_MITEMABOOTSTRAP_FORM_OK'), ENT_QUOTES, 'UTF-8'); ?>"></p>
            </form>
          </div>
        </div>
      </div>
    </section>
