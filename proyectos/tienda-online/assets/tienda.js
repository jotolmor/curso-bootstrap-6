// =========================================================
// JavaScript de la tienda (poquito: el trabajo lo hace PHP).
// Se carga en el <head> SIN defer para aplicar el modo oscuro
// antes de pintar; lo demás espera a que el HTML esté listo.
// =========================================================

// ---- 1. Modo claro / oscuro (se recuerda en este navegador) ----
const raizHtml = document.documentElement
try {
  const guardado = localStorage.getItem('tienda-tema')
  if (guardado) raizHtml.dataset.bsTheme = guardado
} catch {}

function alternarTema () {
  const actual = raizHtml.dataset.bsTheme ||
    (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
  const nuevo = actual === 'dark' ? 'light' : 'dark'
  raizHtml.dataset.bsTheme = nuevo
  try { localStorage.setItem('tienda-tema', nuevo) } catch {}
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-tema]').forEach(boton =>
    boton.addEventListener('click', alternarTema))

  // ---- 2. Selects que envían su formulario al cambiar (ordenar) ----
  document.querySelectorAll('[data-enviar-al-cambiar]').forEach(select =>
    select.addEventListener('change', () => select.form.requestSubmit()))

  // ---- 3. Pedir confirmación antes de acciones peligrosas ----
  // <form data-confirmar="¿Seguro que…?">
  document.querySelectorAll('form[data-confirmar]').forEach(form =>
    form.addEventListener('submit', evento => {
      if (!confirm(form.dataset.confirmar)) evento.preventDefault()
    }))

  // ---- 4. Vista previa de la foto en el panel ----
  const archivo = document.querySelector('[data-vista-previa]')
  if (archivo) {
    const img = document.querySelector(archivo.dataset.vistaPrevia)
    archivo.addEventListener('change', () => {
      const [foto] = archivo.files
      if (foto && img) img.src = URL.createObjectURL(foto)
    })
  }
})
