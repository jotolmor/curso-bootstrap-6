<?php

defined('_JEXEC') or die;

// Contenido de ejemplo: se sustituye publicando un módulo en la posición "preguntas".
?>
    <section class="py-12" id="preguntas" aria-labelledby="titulo-preguntas">
      <div class="container">
        <div class="row justify-content-center">
          <div class="lg:col-8">
            <h2 class="fs-3xl fw-bold text-center mb-8" id="titulo-preguntas">Preguntas frecuentes</h2>
            <div class="accordion">
              <details class="accordion-item" name="faq" open>
                <summary class="accordion-header">¿Hacéis pan sin gluten?</summary>
                <div class="accordion-body">No. En nuestro obrador hay harina de trigo en el aire y no podemos garantizar que no haya contaminación.</div>
              </details>
              <details class="accordion-item" name="faq">
                <summary class="accordion-header">¿Cómo encargo una tarta?</summary>
                <div class="accordion-body">Con el formulario de contacto o por teléfono, al menos 48 horas antes.</div>
              </details>
              <details class="accordion-item" name="faq">
                <summary class="accordion-header">¿Repartís a domicilio?</summary>
                <div class="accordion-body">De momento solo recogida en tienda.</div>
              </details>
            </div>
          </div>
        </div>
      </div>
    </section>
