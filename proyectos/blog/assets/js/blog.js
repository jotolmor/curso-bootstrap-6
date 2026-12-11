/* =========================================================
   JavaScript propio del blog (pequeño a propósito).
   Bootstrap ya se encarga de menús, avisos y diálogos.
   Es un módulo: se carga con <script type="module">.
   ========================================================= */

import { Tooltip, Dialog } from '../vendor/bootstrap/js/bootstrap.bundle.min.js'

// 1. Botón de tema claro/oscuro (se recuerda en localStorage)
document.querySelector('#botonTema')?.addEventListener('click', () => {
  const html = document.documentElement
  const nuevo = html.dataset.bsTheme === 'dark' ? 'light' : 'dark'
  html.dataset.bsTheme = nuevo
  localStorage.setItem('blog-tema', nuevo)
})

// 2. Validación en el navegador antes de enviar (el servidor vuelve a validar SIEMPRE)
for (const form of document.querySelectorAll('form[data-bs-validate]')) {
  form.addEventListener('submit', evento => {
    let primero = null
    for (const campo of form.elements) {
      if (!campo.willValidate) continue
      const ok = campo.validity.valid
      campo.classList.toggle('is-invalid', !ok)
      campo.setAttribute('aria-invalid', String(!ok))
      if (!ok && !primero) primero = campo
    }
    if (primero) {
      evento.preventDefault()
      primero.focus()
    }
  })

  // Al corregir un campo, quitamos la marca de error
  form.addEventListener('input', evento => {
    const campo = evento.target
    if (campo.classList.contains('is-invalid') && campo.validity.valid) {
      campo.classList.remove('is-invalid')
      campo.setAttribute('aria-invalid', 'false')
    }
  })
}

// 3. Tooltips: Bootstrap no los activa solo con el HTML
document.querySelectorAll('[data-bs-toggle="tooltip"]')
  .forEach(el => Tooltip.getOrCreateInstance(el))

// 4. Botones que piden confirmación antes de enviar su formulario (panel: borrar)
//    <button data-confirmar="¿Seguro?"> abre el diálogo #dialogoConfirmar
const dialogo = document.querySelector('#dialogoConfirmar')
let formPendiente = null
for (const boton of document.querySelectorAll('[data-confirmar]')) {
  boton.addEventListener('click', evento => {
    if (!dialogo) return                       // sin diálogo, se envía sin preguntar
    evento.preventDefault()
    formPendiente = boton.form
    dialogo.querySelector('[data-confirmar-texto]').textContent = boton.dataset.confirmar
    Dialog.getOrCreateInstance(dialogo).show()
  })
}
dialogo?.querySelector('[data-confirmar-si]')?.addEventListener('click', () => {
  Dialog.getOrCreateInstance(dialogo).hide()
  formPendiente?.submit()
})
