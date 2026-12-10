// =============================================================
// PORTAL ATALAYA · JavaScript propio (Bootstrap se carga aparte).
// El portal funciona igual sin JavaScript: esto solo lo hace más cómodo.
// =============================================================

// 1. Al pulsar un enlace del menú móvil, cerrar el panel.
const menu = document.getElementById('menuPrincipal')
menu?.addEventListener('click', event => {
  if (menu.open && event.target.closest('a')) {
    menu.querySelector('[data-bs-dismiss="drawer"]')?.click()
  }
})

// 2. "Repite la contraseña": avisar en el navegador si no coincide.
//    (El servidor lo vuelve a comprobar: esto es solo comodidad.)
document.querySelectorAll('[data-igual-que]').forEach(repetir => {
  const original = document.getElementById(repetir.dataset.igualQue)
  const comprobar = () => {
    repetir.setCustomValidity(repetir.value === original.value ? '' : 'No coinciden')
  }
  repetir.addEventListener('input', comprobar)
  original.addEventListener('input', comprobar)
})

// 3. Formularios con data-bs-validate: si hay errores, no enviar y
//    llevar el foco al primer campo mal rellenado.
document.querySelectorAll('form[data-bs-validate]').forEach(formulario => {
  formulario.addEventListener('submit', event => {
    if (!formulario.checkValidity()) {
      event.preventDefault()
      formulario.querySelector(':invalid')?.focus()
    }
  })
})

// 4. Demostración estática (GitHub Pages): no hay PHP que reciba los
//    formularios (ni el buscador), así que los paramos y lo explicamos.
if (document.documentElement.dataset.demo !== undefined) {
  document.querySelectorAll('main form').forEach(formulario => {
    formulario.addEventListener('submit', event => {
      event.preventDefault()
      if (!formulario.checkValidity()) return
      let aviso = formulario.querySelector('.aviso-formulario-demo')
      if (!aviso) {
        aviso = document.createElement('p')
        aviso.className = 'aviso-formulario-demo alert theme-warning mb-0'
        aviso.setAttribute('role', 'status')
        formulario.append(aviso)
      }
      aviso.textContent = 'Esto es la vista estática: aquí no se envía nada. Instala el portal con PHP y MySQL (mira el README) para probarlo de verdad.'
    })
  })
}
