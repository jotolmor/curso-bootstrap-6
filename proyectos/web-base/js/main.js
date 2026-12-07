// La Espiga: el JavaScript propio. Bootstrap se carga aparte.

// 1. Al pulsar un enlace del menú móvil, cerrar el panel.
const menu = document.getElementById('menuPrincipal')
menu?.addEventListener('click', event => {
  if (menu.open && event.target.closest('a')) {
    menu.querySelector('[data-bs-dismiss="drawer"]')?.click()
  }
})

// 2. Formulario de contacto de demostración: valida, pero NO envía nada.
const formulario = document.getElementById('formContacto')
formulario?.addEventListener('submit', event => {
  event.preventDefault()
  const aviso = document.getElementById('avisoContacto')

  if (!formulario.checkValidity()) {
    aviso.textContent = ''
    formulario.querySelector(':invalid')?.focus()
    return
  }

  formulario.reset()
  aviso.textContent = aviso.dataset.mensaje || '¡Gracias! (Demostración: no se ha enviado nada).'
})

// 3. Año del pie, siempre al día.
const anio = document.getElementById('anio')
if (anio) anio.textContent = new Date().getFullYear()
