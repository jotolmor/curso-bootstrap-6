/* =========================================================
   inmobiliaria.js: los pocos detalles que necesitan JS.
   La web funciona igual sin él; esto solo la hace más cómoda.
   ========================================================= */

// 1. Botón de modo claro/oscuro
document.querySelectorAll('[data-tema]').forEach((boton) => {
  boton.addEventListener('click', () => {
    const html = document.documentElement
    const actual = html.dataset.bsTheme ||
      (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
    const nuevo = actual === 'dark' ? 'light' : 'dark'
    html.dataset.bsTheme = nuevo
    try { localStorage.setItem('inmobiliaria-tema', nuevo) } catch {}
  })
})

// 2. «Ordenar por»: al cambiar el desplegable se envía solo
document.querySelectorAll('form[data-autoenviar] select').forEach((select) => {
  select.addEventListener('change', () => select.form.submit())
})

// 3. Botones que piden confirmación antes de borrar (panel)
document.querySelectorAll('form[data-confirmar]').forEach((form) => {
  form.addEventListener('submit', (evento) => {
    if (!confirm(form.dataset.confirmar)) evento.preventDefault()
  })
})

// 4. Vista previa de las fotos antes de subirlas (panel)
const inputFotos = document.querySelector('#fotosNuevas')
const previa = document.querySelector('#fotosPrevia')
if (inputFotos && previa) {
  inputFotos.addEventListener('change', () => {
    previa.replaceChildren()
    for (const archivo of inputFotos.files) {
      if (!archivo.type.startsWith('image/')) continue
      const img = document.createElement('img')
      img.src = URL.createObjectURL(archivo)
      img.alt = archivo.name
      img.className = 'miniatura-panel'
      img.onload = () => URL.revokeObjectURL(img.src)
      previa.append(img)
    }
  })
}
