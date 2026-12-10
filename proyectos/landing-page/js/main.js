// =========================================================
// Brújula · JavaScript propio de la landing page.
// Bootstrap se carga aparte (menú, drawer, acordeón...).
// Aquí solo va lo que es de NUESTRA página.
// =========================================================

// Marcamos que hay JS: el CSS solo esconde los bloques que "aparecen"
// cuando sabe que alguien los va a volver a mostrar.
document.documentElement.classList.add('js')

const reducirMovimiento = matchMedia('(prefers-reduced-motion: reduce)').matches

// ---------- 1. Modo claro / oscuro ----------
const html = document.documentElement
const botonTema = document.getElementById('botonTema')

function temaActual () {
  return html.dataset.bsTheme ||
    (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
}

function pintarBotonTema () {
  const oscuro = temaActual() === 'dark'
  botonTema.querySelector('i').className = oscuro ? 'bi bi-sun' : 'bi bi-moon-stars'
  botonTema.setAttribute('aria-label', oscuro ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro')
}

botonTema.addEventListener('click', () => {
  const nuevo = temaActual() === 'dark' ? 'light' : 'dark'
  html.dataset.bsTheme = nuevo
  try { localStorage.setItem('brujula-tema', nuevo) } catch {}
  pintarBotonTema()
})
pintarBotonTema()

// ---------- 2. Menú móvil: cerrar el drawer al pulsar un enlace ----------
const menu = document.getElementById('menuPrincipal')
menu.addEventListener('click', event => {
  if (menu.open && event.target.closest('a')) {
    menu.querySelector('[data-bs-dismiss="drawer"]')?.click()
  }
})

// ---------- 3. Cabecera: línea inferior al bajar + botón "volver arriba" ----------
const cabecera = document.querySelector('.cabecera')
const volverArriba = document.getElementById('volverArriba')

function alHacerScroll () {
  const bajado = window.scrollY > 10
  cabecera.classList.toggle('con-sombra', bajado)
  volverArriba.hidden = window.scrollY < 600
}
window.addEventListener('scroll', alHacerScroll, { passive: true })
alHacerScroll()

// ---------- 4. Resaltar en el menú la sección que estás viendo ----------
// IntersectionObserver avisa cuando una sección cruza la franja central de la pantalla.
const enlaces = [...document.querySelectorAll('#enlacesMenu a[href^="#"]')]
const secciones = enlaces.map(a => document.querySelector(a.hash)).filter(Boolean)

const vigia = new IntersectionObserver(entradas => {
  for (const entrada of entradas) {
    if (!entrada.isIntersecting) continue
    for (const a of enlaces) {
      const activo = a.hash === '#' + entrada.target.id
      a.classList.toggle('active', activo)
      if (activo) a.setAttribute('aria-current', 'true')
      else a.removeAttribute('aria-current')
    }
  }
}, { rootMargin: '-45% 0px -50% 0px' })
secciones.forEach(s => vigia.observe(s))

// ---------- 5. Animación de aparición al hacer scroll ----------
const bloques = document.querySelectorAll('.aparecer')
if (reducirMovimiento) {
  bloques.forEach(b => b.classList.add('visible'))
} else {
  const observador = new IntersectionObserver(entradas => {
    for (const entrada of entradas) {
      if (entrada.isIntersecting) {
        entrada.target.classList.add('visible')
        observador.unobserve(entrada.target) // solo una vez
      }
    }
  }, { threshold: 0.15 })
  bloques.forEach(b => observador.observe(b))
}

// ---------- 6. Contadores de las cifras ----------
// El HTML ya trae el número final (si no hay JS, se ve bien igualmente).
const formato = new Intl.NumberFormat('es-ES')

function contar (elemento) {
  const final = Number(elemento.dataset.contador)
  const duracion = 1500
  const inicio = performance.now()
  function paso (ahora) {
    const t = Math.min((ahora - inicio) / duracion, 1)
    const suavizado = 1 - Math.pow(1 - t, 3) // empieza rápido y frena al final
    elemento.textContent = formato.format(Math.round(final * suavizado))
    if (t < 1) requestAnimationFrame(paso)
  }
  requestAnimationFrame(paso)
}

const contadores = document.querySelectorAll('[data-contador]')
contadores.forEach(c => { c.textContent = formato.format(Number(c.dataset.contador)) })
if (!reducirMovimiento) {
  const observadorCifras = new IntersectionObserver(entradas => {
    for (const entrada of entradas) {
      if (entrada.isIntersecting) {
        contar(entrada.target)
        observadorCifras.unobserve(entrada.target)
      }
    }
  }, { threshold: 0.6 })
  contadores.forEach(c => observadorCifras.observe(c))
}

// ---------- 7. Precios: mensual / anual ----------
const facturacion = document.getElementById('facturacion')
facturacion.addEventListener('change', event => {
  const modo = event.target.value // "mensual" o "anual"
  document.querySelectorAll('[data-precio-mensual]').forEach(precio => {
    precio.textContent = modo === 'anual' ? precio.dataset.precioAnual : precio.dataset.precioMensual
  })
  document.querySelectorAll('[data-nota-anual]').forEach(nota => {
    nota.textContent = modo === 'anual' ? nota.dataset.notaAnual : nota.dataset.notaMensual
  })
})

// ---------- 8. Formulario de alta (DEMOSTRACIÓN: no envía nada) ----------
// Para enviarlo de verdad necesitarías un servidor o un servicio de formularios.
const formAlta = document.getElementById('formAlta')
const correo = document.getElementById('correo')
const avisoAlta = document.getElementById('avisoAlta')

formAlta.addEventListener('submit', event => {
  event.preventDefault()
  const valido = formAlta.checkValidity()

  // is-invalid: Bootstrap pinta el campo en rojo y muestra el .invalid-feedback
  correo.classList.toggle('is-invalid', !valido)
  correo.setAttribute('aria-invalid', String(!valido))

  if (!valido) {
    avisoAlta.textContent = ''
    correo.focus()
    return
  }

  avisoAlta.textContent = '🎉 ¡Listo! Revisa tu correo. (Es una demostración: no se ha enviado nada).'
  formAlta.reset()
})

// En cuanto la persona corrige el correo, quitamos el rojo
correo.addEventListener('input', () => {
  if (correo.validity.valid) {
    correo.classList.remove('is-invalid')
    correo.removeAttribute('aria-invalid')
  }
})

// ---------- 9. Año del pie, siempre al día ----------
document.getElementById('anio').textContent = new Date().getFullYear()
