/* =========================================================
   demo.js: la demo estática hace en el navegador lo que la
   versión PHP hace en el servidor (filtrar, ordenar y pintar).
   Los datos vienen de datos.js (window.INMUEBLES).
   ========================================================= */

const TIPOS = { piso: 'Piso', atico: 'Ático', casa: 'Casa', chalet: 'Chalet', estudio: 'Estudio', local: 'Local', oficina: 'Oficina' }
const OPERACIONES = { venta: 'Venta', alquiler: 'Alquiler' }
const inmuebles = window.INMUEBLES || []

// Escapar texto antes de meterlo en HTML (como e() en PHP)
const e = (texto) => String(texto ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]))

const precio = (i) => i.precio.toLocaleString('es-ES') + ' €' + (i.operacion === 'alquiler' ? '/mes' : '')

/* ---------- 1. Listado (index.html) ---------- */
const form = document.querySelector('#filtros')
if (form) {
  // Rellenar los desplegables de tipo y zona
  for (const [valor, texto] of Object.entries(TIPOS)) form.tipo.add(new Option(texto, valor))
  for (const zona of [...new Set(inmuebles.map((i) => i.zona))].sort()) form.zona.add(new Option(zona, zona))

  // Los filtros se leen de la URL al entrar (igual que en PHP con $_GET)
  const parametros = new URLSearchParams(location.search)
  for (const [clave, valor] of parametros) {
    const campo = form.elements[clave]
    if (campo) campo.value = valor
  }

  const pintar = () => {
    const f = Object.fromEntries(new FormData(form))
    const q = (f.q || '').trim().toLowerCase()

    let lista = inmuebles.filter((i) =>
      (!f.operacion || i.operacion === f.operacion) &&
      (!f.tipo || i.tipo === f.tipo) &&
      (!f.zona || i.zona === f.zona) &&
      (!f.precio_min || i.precio >= Number(f.precio_min)) &&
      (!f.precio_max || i.precio <= Number(f.precio_max)) &&
      (!f.habitaciones || i.habitaciones >= Number(f.habitaciones)) &&
      (!q || [i.titulo, i.direccion, i.referencia].some((t) => t.toLowerCase().includes(q)))
    )

    const orden = {
      precio_asc: (a, b) => a.precio - b.precio,
      precio_desc: (a, b) => b.precio - a.precio,
      superficie: (a, b) => b.superficie - a.superficie,
      recientes: (a, b) => b.id - a.id,
    }[f.orden] || ((a, b) => b.id - a.id)
    lista = lista.sort(orden)

    document.querySelector('#contador').textContent = lista.length === 1 ? '1 resultado' : `${lista.length} resultados`
    document.querySelector('#sinResultados').hidden = lista.length > 0
    document.querySelector('#resultados').innerHTML = lista.map((i) => `
      <div class="col">
        <article class="card h-100 overflow-hidden tarjeta-inmueble">
          <div class="position-relative">
            <img src="${e(i.fotos[0]?.ruta)}" width="600" height="450" class="card-img-top w-100 h-auto ratio-4x3 object-fit-cover" alt="" loading="lazy">
            <span class="badge ${i.operacion === 'venta' ? 'theme-primary' : 'theme-success'} position-absolute top-0 start-0 m-3">${OPERACIONES[i.operacion]}</span>
          </div>
          <div class="card-body d-flex flex-column">
            <p class="fs-2xl fw-bold mb-1 font-tabular-nums">${precio(i)}</p>
            <h3 class="fs-lg fw-semibold mb-1"><a class="stretched-link fg-1 text-decoration-none" href="inmueble.html?id=${i.id}">${e(i.titulo)}</a></h3>
            <p class="fs-sm fg-2 mb-3"><i class="bi bi-geo-alt" aria-hidden="true"></i> ${e(i.zona)} · ${TIPOS[i.tipo]}</p>
            <ul class="list-unstyled d-flex flex-wrap gap-4 fs-sm fg-2 mb-0 mt-auto pt-3 border-top">
              <li><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i> ${i.superficie} m²</li>
              ${i.habitaciones ? `<li><i class="bi bi-door-open" aria-hidden="true"></i> ${i.habitaciones} hab.</li>` : ''}
              <li><i class="bi bi-droplet" aria-hidden="true"></i> ${i.banos} ${i.banos === 1 ? 'baño' : 'baños'}</li>
            </ul>
          </div>
        </article>
      </div>`).join('')

    // Guardar los filtros en la URL, así se puede compartir la búsqueda
    const url = new URLSearchParams(Object.entries(f).filter(([, v]) => v !== '' && !(v === 'recientes')))
    history.replaceState(null, '', url.size ? '?' + url : location.pathname)
  }

  form.addEventListener('input', pintar)
  form.addEventListener('change', pintar)
  form.addEventListener('submit', (evento) => { evento.preventDefault(); pintar() })
  form.addEventListener('reset', () => setTimeout(pintar))
  pintar()
}

/* ---------- 2. Ficha (inmueble.html?id=N) ---------- */
const ficha = document.querySelector('#ficha')
if (ficha) {
  const id = Number(new URLSearchParams(location.search).get('id'))
  const i = inmuebles.find((x) => x.id === id)

  if (!i) {
    ficha.hidden = true
    document.querySelector('#noEncontrado').hidden = false
  } else {
    document.title = `${i.titulo} · Llave Azul (demo)`
    document.querySelector('#migaRef').textContent = i.referencia
    document.querySelector('#fichaTitulo').textContent = i.titulo
    document.querySelector('#fichaDireccion').textContent = `${i.direccion} · ${i.zona}`
    document.querySelector('#fichaPrecio').textContent = precio(i)
    document.querySelector('#fichaEtiquetas').innerHTML = `
      <span class="badge ${i.operacion === 'venta' ? 'theme-primary' : 'theme-success'}">${OPERACIONES[i.operacion]}</span>
      <span class="badge badge-subtle theme-secondary">${TIPOS[i.tipo]}</span>
      <span class="badge badge-subtle theme-secondary">Ref. ${e(i.referencia)}</span>`

    const total = i.fotos.length
    document.querySelector('#galeriaFotos').innerHTML = i.fotos.map((f, n) => `
      <div class="carousel-item${n === 0 ? ' active' : ''}" role="group" aria-roledescription="diapositiva" aria-label="${n + 1} de ${total}">
        <img src="${e(f.ruta)}" width="1200" height="800" class="d-block w-100 h-auto ratio-4x3 object-fit-cover" alt="${e(f.alt)}"${n ? ' loading="lazy"' : ''}>
      </div>`).join('')
    document.querySelector('#galeriaPuntos').innerHTML = i.fotos.map((f, n) => `
      <button type="button" data-bs-target="#galeria" data-bs-slide-to="${n}"${n === 0 ? ' class="active" aria-current="true"' : ''} aria-label="Foto ${n + 1}"></button>`).join('')

    const dato = (titulo, valor) => `<div class="col"><div class="border rounded-5 p-4 h-100"><dt class="fs-sm fg-2 fw-normal">${titulo}</dt><dd class="fs-xl fw-bold mb-0">${valor}</dd></div></div>`
    document.querySelector('#fichaDatos').innerHTML =
      dato('Superficie', `${i.superficie} m²`) + dato('Habitaciones', i.habitaciones) + dato('Baños', i.banos) +
      dato('Certificado', i.energia ? `<span class="energia energia-${i.energia.toLowerCase()}">${i.energia}</span>` : 'En trámite')

    document.querySelector('#fichaDescripcion').innerHTML = i.descripcion.split('\n').filter(Boolean).map((p) => `<p>${e(p)}</p>`).join('')

    const extras = { ascensor: ['bi-arrow-down-up', 'Ascensor'], garaje: ['bi-car-front', 'Garaje'], terraza: ['bi-flower1', 'Terraza'], piscina: ['bi-water', 'Piscina'] }
    document.querySelector('#fichaExtras').innerHTML = Object.entries(extras).map(([campo, [icono, texto]]) => `
      <li class="col ${i[campo] ? '' : 'fg-3 text-decoration-line-through'}">
        <i class="bi ${i[campo] ? icono + ' fg-success' : 'bi-x-circle'}" aria-hidden="true"></i>
        ${texto}<span class="visually-hidden">${i[campo] ? ': sí' : ': no'}</span>
      </li>`).join('')

    document.querySelector('#cMensaje').value = `Hola, me interesa el inmueble ${i.referencia}. ¿Podemos concertar una visita?`
  }

  // El formulario de la demo no envía nada: solo lo dice
  document.querySelector('#formContacto').addEventListener('submit', (evento) => {
    evento.preventDefault()
    if (!evento.target.checkValidity()) return
    document.querySelector('#contactoEstado').innerHTML =
      '<div class="alert theme-info">✅ Todo correcto. En la versión PHP este mensaje se guarda en la tabla <code>mensajes</code> y aparece en el panel.</div>'
  })
}
