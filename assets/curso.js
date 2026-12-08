// =========================================================
// Utilidades del campus del curso (no son parte de Bootstrap)
// 1) Debajo de cada .demo genera un bloque con su código.
//    - data-css="nombre1 nombre2" → muestra también el CSS de los
//      <style data-efecto="nombre1"> de la página.
//    - data-abierto → el código se muestra desplegado.
//    - data-sin-codigo → no genera nada.
//    - <template class="fuente"> dentro de la demo → muestra ese HTML
//      en lugar del HTML real de la demo.
// 2) Botón de modo claro/oscuro que recuerda tu elección.
// 3) Pie de página con el botón de donación en todas las páginas.
// =========================================================

// ---- 0. Donaciones: CAMBIA AQUÍ el enlace (un solo sitio) ----
// Si lo dejas vacío (''), no aparece nada de donaciones: ni el
// pie ni las secciones marcadas con [data-donar-seccion] (que
// llevan el atributo hidden). Los <a data-donar> toman este enlace.
const DONACIONES = {
  url: 'https://github.com/sponsors/jotolmor',
  texto: 'Apoya el curso en GitHub Sponsors'
}

// ---- 1. Modo oscuro -------------------------------------
const html = document.documentElement
try {
  const guardado = localStorage.getItem('curso-tema')
  if (guardado) html.dataset.bsTheme = guardado
} catch {}

window.alternarTema = () => {
  const actual = html.dataset.bsTheme ||
    (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
  const nuevo = actual === 'dark' ? 'light' : 'dark'
  html.dataset.bsTheme = nuevo
  try { localStorage.setItem('curso-tema', nuevo) } catch {}
}

// ---- 1b. Progreso: recuerda qué lecciones has abierto ----
try {
  const pagina = location.pathname.split('/').pop() || 'index.html'
  if (pagina !== 'index.html' && pagina !== 'acerca.html') {
    const vistas = JSON.parse(localStorage.getItem('curso-vistas') || '[]')
    if (!vistas.includes(pagina)) {
      vistas.push(pagina)
      localStorage.setItem('curso-vistas', JSON.stringify(vistas))
    }
  }
} catch {}

// ---- 2. Código automático -------------------------------
function limpiarIndentacion (texto) {
  const lineas = texto.replace(/^\n+|\s+$/g, '').split('\n')
  const sangrias = lineas.filter(l => l.trim()).map(l => l.match(/^\s*/)[0].length)
  const min = sangrias.length ? Math.min(...sangrias) : 0
  return lineas.map(l => l.slice(min)).join('\n')
}

function bloqueCodigo (titulo, codigo) {
  const caja = document.createElement('div')
  caja.className = 'codigo-bloque'

  const cabecera = document.createElement('div')
  cabecera.className = 'codigo-cabecera'
  const etiqueta = document.createElement('span')
  etiqueta.textContent = titulo
  const copiar = document.createElement('button')
  copiar.type = 'button'
  copiar.className = 'btn-text theme-primary btn-sm'
  copiar.textContent = '📋 Copiar'
  copiar.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(codigo)
      copiar.textContent = '✅ ¡Copiado!'
    } catch {
      copiar.textContent = 'Selecciona y copia a mano'
    }
    setTimeout(() => { copiar.textContent = '📋 Copiar' }, 1800)
  })
  cabecera.append(etiqueta, copiar)

  const pre = document.createElement('pre')
  const code = document.createElement('code')
  code.textContent = codigo
  pre.append(code)

  caja.append(cabecera, pre)
  return caja
}

document.querySelectorAll('.demo').forEach(demo => {
  if (demo.hasAttribute('data-sin-codigo')) return

  const fuente = demo.querySelector('template.fuente')
  const codigoHtml = limpiarIndentacion(fuente ? fuente.innerHTML : demo.innerHTML)
    .replace(/ aria-describedby="(tooltip|popover)[^"]*"| data-bs-original-title="[^"]*"/g, '')

  const nombresCss = (demo.dataset.css || '').split(/\s+/).filter(Boolean)
  const codigoCss = nombresCss
    .map(n => document.querySelector(`style[data-efecto="${n}"]`))
    .filter(Boolean)
    .map(s => limpiarIndentacion(s.textContent))
    .join('\n\n')

  const details = document.createElement('details')
  details.className = 'codigo'
  if (demo.hasAttribute('data-abierto')) details.open = true
  details.innerHTML = '<summary>👀 Ver código</summary>'
  if (codigoCss) details.append(bloqueCodigo('CSS', codigoCss))
  details.append(bloqueCodigo('HTML', codigoHtml))
  demo.after(details)
})

// ---- 3. Pie de página con donación ----------------------
if (DONACIONES.url) {
  document.querySelectorAll('a[data-donar]').forEach(a => { a.href = DONACIONES.url })
  document.querySelectorAll('[data-donar-seccion]').forEach(el => { el.hidden = false })

  const pie = document.createElement('footer')
  pie.className = 'pie-curso border-top'
  pie.innerHTML = `
    <div class="container py-6 d-flex flex-column md:flex-row align-items-center justify-content-between gap-3 text-center md:text-start">
      <p class="fs-sm fg-3 mb-0">Este curso es gratuito. Si te está sirviendo, puedes ayudar a mantenerlo actualizado.</p>
      <a class="btn-outline theme-secondary btn-sm pie-donar" target="_blank" rel="noopener"></a>
    </div>`
  const enlace = pie.querySelector('.pie-donar')
  enlace.href = DONACIONES.url
  enlace.textContent = '💜 ' + DONACIONES.texto
  const main = document.querySelector('main')
  if (main && main.parentElement === document.body) main.after(pie)
  else document.body.append(pie)
}
