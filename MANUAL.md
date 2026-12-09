# 📘 Manual de Bootstrap 6: de cero a experto

> Tu profe de Bootstrap te habla 👋. Este manual es la teoría. Cada módulo tiene su **lección práctica en HTML** dentro de esta carpeta: ábrela en el navegador, mira el resultado, abre el código y cámbialo. Así se aprende de verdad: tocando.
>
> **Versión usada:** Bootstrap **6.0.0-alpha.2** (la que enlaza la documentación oficial de v6).
> Ojo: es una *alpha*. Para un proyecto profesional que tengas que entregar ya, Bootstrap 5.3 sigue siendo la versión estable. Pero si estás aprendiendo **ahora**, aprende v6: es el futuro y sus ideas (tokens, temas, `md:` prefijos) son mucho más modernas.

---

## Índice

| Módulo | Tema | Lección práctica |
|---|---|---|
| 0 | Qué es Bootstrap y cómo pensar en él | — |
| 1 | Instalación, plantilla base y gramática de clases | `leccion-01-primeros-pasos.html` (L1) |
| 2 | Layout: contenedores, grid, flexbox, espaciado (resumen) | `leccion-flexbox.html` (L2) |
| 3 | Componentes esenciales | `leccion-02-componentes.html` (L5) |
| 4 | Colores, temas y modo oscuro | `leccion-03-colores-y-temas.html` (L9) |
| 5 | Tipografía y fuentes personalizadas | `leccion-04-tipografia.html` (L12) |
| 6 | Efectos: sombras, hover, transiciones, animaciones | `leccion-05-efectos.html` (L13) |
| 7 | Personalización avanzada (variables, capas, Sass) | `leccion-personalizacion.html` (L45) |
| 8 | Proyecto final: landing page completa | `proyecto-final.html` |
| 9 | Chuleta (cheat sheet) y retos | este manual |
| 10 | Grid a fondo | `leccion-grid.html` (L3) |
| 11 | Utilidades a fondo | `leccion-utilidades.html` (L4) |
| 12 | Formularios a fondo | `leccion-formularios.html` (L6) |
| 13 | Navegación y contenido | `leccion-navegacion-contenido.html` (L7) |
| 14 | Componentes interactivos y JavaScript | `leccion-javascript.html` (L8) |
| 15 | Accesibilidad, rendimiento y buenas prácticas | `leccion-accesibilidad.html` (L46) |
| 16 | Hero profesional | `leccion-hero.html` (L14) |
| 17 | Carrusel de imágenes | `leccion-carrusel.html` (L15) |
| 18 | Sliders de imágenes | `leccion-sliders.html` (L16) |
| 19 | Efectos 3D con movimiento | `leccion-3d.html` (L17) |
| 20 | Cambiar y combinar colores | `leccion-combinar-colores.html` (L10) |
| 21 | Degradados y degradados en movimiento | `leccion-degradados.html` (L11) |
| 22 | Iconos y redes sociales | `leccion-iconos-redes.html` (L18) |
| 23 | Menús de todo tipo | `leccion-menus.html` (L19) |
| 24 | Footers profesionales | `leccion-footer.html` (L20) |
| 25 | Formularios profesionales | `leccion-formularios-pro.html` (L21) |
| 26 | Tarjetas de todo tipo | `leccion-tarjetas.html` (L22) |
| 27 | Tablas de todo tipo | `leccion-tablas.html` (L23) |
| 28 | Galerías de imágenes | `leccion-galerias.html` (L24) |
| 29 | Botones de todo tipo | `leccion-botones.html` (L25) |
| 30 | Ventanas modales | `leccion-modales.html` (L26) |
| 31 | Acordeones y desplegables | `leccion-acordeones.html` (L27) |
| 32 | Pestañas | `leccion-pestanas.html` (L28) |
| 33 | Crear una web completa | `leccion-crear-pagina.html` (L47) |
| 34 | Convertir a WordPress | `leccion-wordpress.html` (L48) |
| 35 | Convertir a Joomla | `leccion-joomla.html` (L49) |
| 36 | Alertas y avisos | `leccion-alertas.html` (L29) |
| 37 | Barras de progreso | `leccion-progreso.html` (L30) |
| 38 | Migas de pan (breadcrumbs) | `leccion-breadcrumbs.html` (L31) |
| 39 | Paginación | `leccion-paginacion.html` (L32) |
| 40 | Tooltips | `leccion-tooltips.html` (L33) |
| 41 | Popovers | `leccion-popovers.html` (L34) |
| 42 | Spinners | `leccion-spinners.html` (L35) |
| 43 | Notificaciones toast | `leccion-toasts.html` (L36) |
| 44 | Listas | `leccion-listas.html` (L37) |
| 45 | Badges | `leccion-badges.html` (L38) |
| 46 | Offcanvas | `leccion-offcanvas.html` (L39) |
| 47 | Scrollspy | `leccion-scrollspy.html` (L40) |
| 48 | Combobox | `leccion-combobox.html` (L41) |
| 49 | Datepicker | `leccion-datepicker.html` (L42) |
| 50 | El CSS de Bootstrap a fondo | `leccion-css-bootstrap.html` (L43) |
| 51 | El JavaScript de Bootstrap a fondo | `leccion-js-bootstrap.html` (L44) |

> 🗺️ **Orden recomendado de estudio** (el mismo que el campus `index.html`): L1 → L2 Flexbox → L3 Grid → L4 Utilidades → 🛠️ P1 → L5 Componentes → L6 Formularios → L7 Navegación → L8 JavaScript → 🛠️ P2 → L9 Colores → L10 Combinar colores → L11 Degradados → L12 Tipografía → L13 Efectos → 🛠️ P3 → L14 Hero → L15 Carrusel → L16 Sliders → L17 3D → L18 Iconos y redes → L19 Menús → L20 Footers → 🛠️ P4 → L21 Formularios pro → L22 Tarjetas → L23 Tablas → L24 Galerías → L25 Botones → L26 Modales → L27 Acordeones → L28 Pestañas → 🛠️ P5 → L29 Alertas → L30 Progreso → L31 Migas de pan → L32 Paginación → L33 Tooltips → L34 Popovers → L35 Spinners → L36 Toasts → L37 Listas → L38 Badges → L39 Offcanvas → L40 Scrollspy → L41 Combobox → L42 Datepicker → 🛠️ P6 → L43 CSS de Bootstrap → L44 JavaScript de Bootstrap → L45 Personalización → L46 Accesibilidad → 🛠️ P7 → L47 Crear web → L48 WordPress → L49 Joomla → 🏆 Proyecto final. Los módulos 10–51 del manual amplían los temas con lección propia.

### 🛠️ Proyectos prácticos entre bloques

Cada cierto número de lecciones hay un **proyecto práctico**: una página donde construyes algo real con lo que acabas de aprender, paso a paso, con pistas, código completo, ampliaciones y una rúbrica para autoevaluarte. Sirven para el alumno que estudia solo y para el profe que quiere una clase práctica.

| Proyecto | Va tras | Qué construyes | Archivo |
|---|---|---|---|
| P1 | L4 Utilidades | Tu página de perfil responsive (solo layout y utilidades) | `practica-1-perfil.html` |
| P2 | L8 JavaScript | La web de un club: navbar, tarjetas, formulario validado y componentes con JS | `practica-2-club.html` |
| P3 | L13 Efectos | La carta de una heladería con identidad propia: color, modo oscuro, degradados, tipografía y efectos | `practica-3-identidad.html` |
| P4 | L20 Footers | Landing de un festival: menú, hero, carrusel, 3D, redes y footer | `practica-4-festival.html` |
| P5 | L28 Pestañas | Catálogo de tienda online: tarjetas, galería, diálogo, pestañas, tablas, FAQ y checkout | `practica-5-tienda.html` |
| P6 | L42 Datepicker | Panel de administración: drawer, estadísticas, tabla paginada, filtros, ayudas y toasts | `practica-6-panel.html` |
| P7 | L46 Accesibilidad | Tu mini sistema de diseño: tokens, capas, componente propio y auditoría de accesibilidad | `practica-7-sistema-diseno.html` |

Empieza abriendo **`index.html`**: es el campus del curso con enlaces a todo.

---

## Módulo 0 — ¿Qué es Bootstrap? 🤔

Bootstrap es un **framework CSS + JavaScript**. Traducción: un montón de clases ya escritas que tú pones en tu HTML para que quede bonito y *responsive* (que se adapte a móvil, tablet y PC) sin escribir apenas CSS.

```html
<button class="btn-solid theme-primary">Soy un botón bonito</button>
```

Sin Bootstrap tendrías que escribir 20 líneas de CSS para ese botón. Con Bootstrap, una clase.

### Las 3 piezas mentales de Bootstrap

1. **Layout** → *dónde* va cada cosa (contenedores, filas, columnas).
2. **Componentes** → *piezas* ya montadas (botones, tarjetas, menús, diálogos).
3. **Utilidades** → *ajustes finos* de una sola propiedad (`p-3` = padding, `fg-primary` = color de texto, `shadow-lg` = sombra).

Si entiendes estas tres capas, entiendes Bootstrap. Todo lo demás es vocabulario.

### Qué cambia en Bootstrap 6 (si vienes de v5 o de tutoriales viejos)

Muchos tutoriales de YouTube son de v4/v5. Esto **ya no funciona igual** en v6:

| Antes (v5) | Ahora (v6) |
|---|---|
| `btn btn-primary` | `btn-solid theme-primary` |
| `btn-outline-primary` | `btn-outline theme-primary` |
| `col-md-6`, `d-lg-none` | `md:col-6`, `lg:d-none` (breakpoint **delante** con dos puntos) |
| `text-primary`, `text-muted` | `fg-primary`, `fg-secondary` |
| `modal` | `dialog` (usa el `<dialog>` nativo) |
| `offcanvas` | `drawer` |
| `dropdown` | `menu` |
| `fs-1` … `fs-6` | `fs-xs`, `fs-sm`, `fs-md`, `fs-lg`, `fs-xl`, `fs-2xl` … `fs-6xl` |
| `display-1`, `lead` | eliminadas → usa `fs-*` + `fw-*` |
| `xxl` | `2xl` |
| `<script src>` | `<script type="module" src>` (JS solo como módulo ES) |

---

## Módulo 1 — Instalación y plantilla base 🚀

### Opción A: CDN (la que usamos en el curso)

Cero instalación. Copias esto y listo:

```html
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi primera página con Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
          crossorigin="anonymous">
  </head>
  <body>
    <div class="container py-5">
      <h1>¡Hola, Bootstrap!</h1>
      <button class="btn-solid theme-primary">Mi primer botón</button>
    </div>

    <script type="module"
            src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
            crossorigin="anonymous"></script>
  </body>
</html>
```

Línea a línea:
- `<meta name="viewport">` → **obligatorio** para que el móvil no muestre la web en miniatura.
- El `<link>` del CSS va en el `<head>`.
- El `<script type="module">` va al final del `<body>`. El *bundle* incluye todo lo necesario (Floating UI para menús/tooltips y el calendario del datepicker).
- `integrity` + `crossorigin` → seguridad (SRI): el navegador comprueba que el archivo no ha sido manipulado. **Nunca inventes el hash**; cópialo de la documentación oficial.

### Opción B: npm + Sass (para personalizar a fondo)

```powershell
npm install bootstrap@6.0.0-alpha.2 @floating-ui/dom vanilla-calendar-pro
```
```powershell
npm install --save-dev sass autoprefixer postcss postcss-cli
```

Lo veremos en el Módulo 7. Para aprender, el CDN es perfecto.

> ⚠️ Bootstrap 6 necesita un navegador moderno (soporte de `oklch()` y `color-mix()`): Chrome, Edge, Firefox y Safari actuales.

---

### 1.x Ampliación (Lección 1)

### Novedades de v6 de un vistazo
| Novedad | Ejemplo |
|---|---|
| Prefijos responsive delante | `md:col-6`, `lg:d-none` (antes `col-md-6`) |
| Colores `oklch()` + `color-mix()` | `--bs-blue-500: oklch(60% 0.24 240deg)` |
| `light-dark()` y `color-scheme: light dark` | sigue el tema del sistema |
| Capas `@layer` | `colors, config, root, reboot, layout, content, forms, components, custom, helpers, utilities` |
| Temas separados del componente | `btn-solid theme-primary` (adiós `btn-primary`) |
| HTML nativo | `<dialog>` (Dialog, Drawer), `<details name>` (acordeón) |
| JS como módulo ESM | `type="module"`, `import { Tooltip } from '…'` |
| Componentes nuevos | Combobox, Datepicker, OtpInput, Strength, Range, NavOverflow, Toggler, Menu |

### Herramientas
VS Code + extensión **Live Server** (recarga sola, evita los límites de `file://`), navegador actualizado y **DevTools** (`F12` / clic derecho → Inspeccionar). En *Estilos* verás cada regla con su `@layer`; lo tachado ha perdido. `Ctrl+Mayús+M` = modo dispositivo.

### Qué significa cada atributo del CDN
- `integrity` = huella SRI; si no coincide, el archivo se bloquea.
- `crossorigin="anonymous"` = obligatorio para que funcione `integrity`.
- `type="module"` = el bundle es ESM; sin él: *Unexpected token 'export'*.
- Sin `<meta name="viewport">`, el móvil finge medir ~980 px: todo diminuto y los `md:` activos.

### Gramática de clases
- Componentes: `btn-solid` + `theme-primary` + `btn-lg` (componente-variante + tema + tamaño).
- Utilidades: propiedad + lado + valor → `px-5`, `mt-3`, `fw-bold`, `fg-2`, `bg-1`.
- Responsive: `md:` + clase → “desde tablet en adelante”. `md:d-none` = ocultar **desde** tablet; solo en móvil: `d-block md:d-none`.

### Errores típicos del principiante
Clases de v5 (`col-md-6`, `btn-primary`, `text-muted`) · olvidar el viewport · JS sin `type="module"` · `integrity` mal copiado · `col` sin `row` · tu CSS sin capa gana a las utilidades (usa `@layer custom { }`) · las clases mal escritas no dan error, simplemente no hacen nada.

---

## Módulo 2 — Layout: el esqueleto de la página 🦴

### 2.1 Contenedores

| Clase | Qué hace |
|---|---|
| `container` | Ancho máximo centrado que crece por pasos según la pantalla |
| `container-fluid` | Siempre 100 % de ancho |
| `md:container` | 100 % hasta `md`, después se comporta como `container` |

### 2.2 Breakpoints (puntos de ruptura)

| Prefijo | Desde | Dispositivo típico |
|---|---|---|
| *(ninguno)* | 0 px | Móvil |
| `sm:` | 576 px | Móvil grande |
| `md:` | 768 px | Tablet |
| `lg:` | 1024 px | Portátil |
| `xl:` | 1280 px | Escritorio |
| `2xl:` | 1536 px | Pantalla grande |

🧠 **Regla de oro: Bootstrap es *mobile first*.** Una clase sin prefijo se aplica a todo. Una clase `md:` se aplica **de md hacia arriba**. Así que diseñas para móvil y vas “añadiendo” para pantallas grandes.

```html
<div class="col-12 md:col-6 lg:col-4">
  Móvil: ancho completo · Tablet: mitad · Portátil: un tercio
</div>
```

### 2.3 El grid de 12 columnas

```html
<div class="container">
  <div class="row g-4">          <!-- fila con separación (gutter) -->
    <div class="md:col-8">Contenido principal</div>
    <div class="md:col-4">Barra lateral</div>
  </div>
</div>
```

- Una `row` siempre va dentro de un contenedor y contiene columnas.
- Las columnas suman **12**. `col-6` + `col-6` = dos mitades. `col` a secas = “repartíos el espacio a partes iguales”.
- `col-auto` = tan ancha como su contenido.
- `g-*` (gutter) = separación entre columnas. `gx-*` horizontal, `gy-*` vertical.
- `row-cols-3` = “cada hijo ocupa un tercio” (genial para galerías de cards): `row row-cols-1 md:row-cols-3`.
- `md:offset-2` = deja 2 columnas vacías a la izquierda.

### 2.4 Espaciado: margin y padding

Fórmula: **`{propiedad}{lado}-{tamaño}`**

- Propiedad: `m` (margin) · `p` (padding)
- Lado: `t` arriba · `b` abajo · `s` inicio (izquierda) · `e` final (derecha) · `x` horizontal · `y` vertical · *(nada)* = todos
- Tamaño (v6): `0`, `1` (0.25rem), `2` (0.375rem), `3` (0.5rem), `4` (0.75rem), `5` (1rem), `6` … `12` (de 1.25rem a 3rem en pasos de 0.25rem), `auto`

```html
<div class="p-5 mb-8 mx-auto">...</div>   <!-- padding 1rem, margen abajo 2rem, centrado -->
<div class="p-3 md:p-8">...</div>          <!-- poco padding en móvil, más en tablet+ -->
```

⚠️ Si vienes de v5: los números **han cambiado**. En v5 `p-3` era 1rem; en v6 `p-3` es 0.5rem y `p-5` es 1rem.

### 2.5 Display y Flexbox

```html
<div class="d-none md:d-block">Solo visible en tablet o más</div>
<div class="d-flex justify-content-between align-items-center gap-3">
  <span>Izquierda</span><span>Derecha</span>
</div>
```

| Clase | Qué hace |
|---|---|
| `d-flex`, `d-grid`, `d-none`, `d-block`, `d-inline-flex` | Tipo de display |
| `flex-column`, `flex-row`, `flex-wrap` | Dirección / ajuste |
| `justify-content-{start,center,end,between,around,evenly}` | Eje principal |
| `align-items-{start,center,end,stretch}` | Eje cruzado |
| `gap-*` | Espacio entre hijos |
| `flex-grow-1`, `ms-auto` | Empujar elementos |
| `vstack`, `hstack` | Pilas verticales/horizontales rápidas con `gap` |

#### Flexbox en 6 ideas (lección completa: `leccion-flexbox.html`)

1. **Padre e hijos:** `d-flex` va en el padre y solo afecta a sus hijos directos.
2. **Dos ejes:** el **principal** (la dirección: fila con `flex-row`) se controla con `justify-content-*`; el **cruzado** (perpendicular) con `align-items-*`. ⚠️ Con `flex-column` los ejes giran.
3. **Centrar:** `d-flex justify-content-center align-items-center`.
4. **Espacio:** `gap-*` entre hijos; `flex-wrap` para saltar de línea.
5. **Hijos:** `flex-grow-1` (me quedo el sobrante), `flex-shrink-0` (no me aplastes), `align-self-*` (excepción), `order-*` (orden visual).
6. **Márgenes auto:** `ms-auto` empuja a la derecha y `mt-auto` empuja abajo (botones alineados en tarjetas).

```html
<!-- Navbar típica -->
<div class="d-flex align-items-center gap-4">
  <strong>Logo</strong>
  <a href="#">Inicio</a><a href="#">Blog</a>
  <button class="btn-solid theme-primary ms-auto">Entrar</button>
</div>

<!-- Columna en móvil, fila desde tablet -->
<div class="d-flex flex-column md:flex-row gap-3">…</div>
```

**¿Flexbox o grid?** Flexbox para **una dimensión** (una fila o una columna: menús, barras, el interior de una tarjeta). Grid (`row`/`col`) para **dos dimensiones** (la estructura de la página, galerías).

### 2.6 Otras utilidades de layout

`w-25/50/75/100`, `h-100`, `max-w-100`, `position-relative/absolute/sticky-top`, `top-0`, `start-100`, `translate-middle`, `overflow-hidden`, `text-center`, `rounded-0…9`, `rounded-pill`, `border`, `border-0`.

---

## Módulo 3 — Componentes 🧩

Los componentes son piezas listas. La idea nueva de v6: **variante + tema**.

```html
<button class="btn-solid   theme-primary">Sólido</button>
<button class="btn-outline theme-success">Contorno</button>
<button class="btn-subtle  theme-danger">Suave</button>
<button class="btn-text    theme-accent">Solo texto</button>
```

La variante (`btn-solid`) dice **la forma**; el tema (`theme-primary`) dice **el color**. Y `theme-*` funciona igual en alertas, badges, cards… ¡aprendes una vez, usas en todos lados!

Temas incluidos: `primary`, `accent`, `secondary`, `success`, `danger`, `warning`, `info`, `inverse`.

### Catálogo esencial

| Componente | Marcado mínimo |
|---|---|
| Botón | `<button class="btn-solid theme-primary">` · tamaños `btn-sm`, `btn-lg` |
| Badge | `<span class="badge theme-danger">` · `badge-subtle`, `badge-outline` |
| Alerta | `<div class="alert theme-warning" role="alert"><p>…</p></div>` |
| Card | `<div class="card"><img class="card-img-top"><div class="card-body">…</div></div>` |
| Navbar | `<nav class="navbar md:navbar-expand">` + `drawer` para el menú móvil |
| Menú (antes dropdown) | botón con `data-bs-toggle="menu"` + hermano `<div class="menu">` con `menu-item` |
| Diálogo (antes modal) | `<dialog class="dialog" id="x">` + botón `data-bs-toggle="dialog" data-bs-target="#x"` |
| Drawer (antes offcanvas) | `<dialog class="drawer drawer-start" id="x">` + `data-bs-toggle="drawer"` |
| Acordeón | `<details class="accordion-item" name="grupo">` + `<summary class="accordion-header">` |
| Tooltip | `data-bs-toggle="tooltip" data-bs-title="Hola"` |
| Spinner | `<div class="spinner-border" role="status">` · `spinner-grow` |
| Placeholder | `<span class="placeholder col-6"></span>` dentro de `placeholder-wave` |
| Formularios | `form-control`, `form-label`, `<input class="check">`, `<input class="radio">`, `.switch` |
| Nuevos en v6 | `chip`, `avatar`, `stepper`, `datepicker`, `otp`, `combobox`, `prose` |

👉 Todos están montados y funcionando en **`leccion-02-componentes.html`**.

### JavaScript en v6

Basta con cargar el bundle (`type="module"`). Los atributos `data-bs-*` se activan solos. Si quieres controlar algo desde JS:

```html
<script type="module">
  import { Dialog } from 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js'
  const d = Dialog.getOrCreateInstance('#miDialogo')
  await d.show()   // en v6 show()/hide() devuelven una promesa
</script>
```

---

### La fórmula de v6 (ampliación, Lección 5)
**componente/variante + tema + tamaño + estado**. La variante decide la forma; el `theme-*` decide el color. **Sin tema, el componente sale gris neutro** (v6 no tiene tema por defecto).

```html
<button type="button" class="btn-solid theme-success btn-lg" disabled>Guardar</button>
```

`.theme-*` solo rellena variables (`--bs-theme-bg`, `-contrast`, `-fg`, `-fg-emphasis`, `-bg-subtle`, `-bg-muted`, `-border`, `-focus-ring`, `-base`) y cada componente usa los roles que necesita. Se **hereda**: ponlo en un padre y vale para todos los hijos. `theme-reset` lo anula.

| Clase | Uso |
| --- | --- |
| `btn-solid` | Acción principal (una por bloque) |
| `btn-solid btn-styled` | Solid con relieve (`btn-styled` siempre junto a `btn-solid`) |
| `btn-subtle` / `btn-outline` | Secundarias |
| `btn-text` | Terciarias |
| `btn btn-link` | Acción con aspecto de enlace |

- Tamaños `btn-xs`, `btn-sm`, `btn-lg`; ancho completo con un padre `d-grid`.
- Estados: atributo `disabled`, clase `active`, `data-bs-toggle="button"` + `aria-pressed`. Cargando: `disabled` + `<span class="spinner-border spinner-sm" aria-hidden="true"></span>`.
- Grupos: `btn-group`, `btn-group-vertical`, `btn-toolbar`. `<a>` para navegar, `<button type="button">` para actuar.
- `badge` (+ `badge-subtle`, `badge-outline`, `badge-lg`) · `chip` (+ `chip-dismiss`, `active`) · `avatar` (+ `avatar-xs…xl`, `avatar-stack`, `avatar-status status-online`).
- Cards **sin sombra ni ancho** por defecto: grid `row-cols-*` + `h-100` + `shadow-sm` si la quieres. Variantes `card-row`, `card-img-overlay`, `card-subtle`, `card-translucent`; `stretched-link` hace pulsable la card entera.

| Feedback | Clases | Cuándo |
| --- | --- | --- |
| Progreso | `progress` > `progress-bar` (+ `-striped`, `-animated`, `progress-stacked`) | Sabes el % |
| Spinner | `spinner-border`, `spinner-grow`, `spinner-sm` | Espera corta sin % |
| Placeholder | `placeholder col-*` + `placeholder-wave/pulse` | Carga de contenido (skeleton) |
| List group | `list-group-item`, `-action`, `-flush`, `-numbered` | Filas de "cosas" |
| Stepper | `stepper` > `stepper-item active` | Pasos con nombre |

> 👉 Todo esto en vivo, con laboratorio de botones, en `leccion-02-componentes.html` (Lección 5).

---

## Módulo 4 — Colores, temas y modo oscuro 🎨

### 4.1 Cómo funciona el color en v6 (la tubería)

1. **16 tonos base** en `oklch()`: blue, indigo, violet, purple, pink, red, orange, amber, yellow, lime, green, teal, cyan, brown, gray, pewter.
2. Cada tono genera una **escala** automática: `--bs-blue-025`, `-050`, `-100` … `-500` … `-975`.
3. Los **temas semánticos** (`primary`, `danger`…) apuntan a esas escalas.
4. Los componentes leen solo los **roles** del tema (`--bs-theme-bg`, `--bs-theme-fg`…), nunca un color directo.

Por eso cambiar `primary` de azul a morado cambia **toda** la web de golpe.

### 4.2 Utilidades de color

| Clase | Para qué |
|---|---|
| `fg-primary` | Texto de color |
| `fg-emphasis-primary` | Texto con más contraste |
| `fg-contrast-primary` | Texto legible **encima** de `bg-primary` |
| `bg-primary` | Fondo sólido |
| `bg-subtle-primary` / `bg-muted-primary` | Fondo suave / algo más intenso |
| `border-primary`, `border-subtle-primary` | Bordes |
| `bg-1` … `bg-4`, `fg-1` … `fg-4` | Superficies y textos neutros |
| `bg-opacity-50`, `fg-opacity-70` | Opacidad en pasos de 10 |
| `bg-gradient` | Degradado sutil sobre el fondo |

Combinación clásica: `class="bg-primary fg-contrast-primary p-5 rounded-5"`.

### 4.3 Modo oscuro (gratis)

Bootstrap 6 sigue por defecto el modo del sistema operativo. Para forzar uno:

```html
<html data-bs-theme="dark">          <!-- toda la página oscura -->
<div data-bs-theme="light">…</div>   <!-- un trozo claro dentro -->
```

Cambiarlo con un botón:

```js
const html = document.documentElement
html.dataset.bsTheme = html.dataset.bsTheme === 'dark' ? 'light' : 'dark'
```

Truco pro para tus propios colores: usa `light-dark()` de CSS y se adaptan solos.

```css
.mi-caja { background: light-dark(#fff7ed, #431407); }
```

### 4.4 Tus propios colores SIN Sass (variables CSS)

Todo son variables CSS con prefijo `--bs-`. Puedes cambiarlas en tu propio CSS:

```css
/* Cambiar el primary de toda la web a un morado */
:root {
  --bs-primary-base: var(--bs-purple-500);
  --bs-primary-bg: var(--bs-purple-500);
  --bs-primary-fg: light-dark(var(--bs-purple-600), var(--bs-purple-400));
  --bs-primary-bg-subtle: light-dark(var(--bs-purple-100), var(--bs-purple-900));
  --bs-primary-border: light-dark(var(--bs-purple-300), var(--bs-purple-600));
}
```

### 4.5 Crear un tema nuevo (`theme-marca`)

```css
.theme-marca {
  --bs-theme-base: oklch(65% 0.2 30);          /* tu color de marca */
  --bs-theme-bg: oklch(65% 0.2 30);
  --bs-theme-bg-subtle: light-dark(oklch(95% 0.04 30), oklch(28% 0.07 30));
  --bs-theme-bg-muted: light-dark(oklch(90% 0.07 30), oklch(35% 0.09 30));
  --bs-theme-fg: light-dark(oklch(50% 0.2 30), oklch(78% 0.13 30));
  --bs-theme-fg-emphasis: light-dark(oklch(38% 0.15 30), oklch(88% 0.08 30));
  --bs-theme-border: light-dark(oklch(80% 0.1 30), oklch(50% 0.15 30));
  --bs-theme-contrast: white;
  --bs-theme-focus-ring: oklch(65% 0.2 30 / .5);
}
```

Y ya funciona en cualquier componente: `<button class="btn-solid theme-marca">`, `<div class="alert theme-marca">`…

> 💡 **¿Qué es `oklch()`?** Un formato de color moderno: `oklch(Luminosidad Croma Tono)`. L = 0–100 % (oscuro→claro), C = 0–0.37 (gris→saturado), H = 0–360 (rueda de color: 30 naranja, 140 verde, 240 azul, 300 morado). Ventaja: si mantienes L igual, todos los colores *parecen* igual de claros. Perfecto para paletas armónicas.

---

## Módulo 5 — Tipografía ✍️

### 5.1 Utilidades de texto

| Qué | Clases |
|---|---|
| Tamaño | `fs-xs`, `fs-sm`, `fs-md`, `fs-lg`, `fs-xl`, `fs-2xl` … `fs-6xl` (de `lg` hacia arriba son **fluidos**: crecen con la pantalla) |
| Peso | `fw-light`, `fw-normal`, `fw-medium`, `fw-semibold`, `fw-bold`, `fw-bolder`, `fw-lighter` |
| Estilo | `fst-italic`, `fst-normal` |
| Alineación | `text-start`, `text-center`, `text-end`, `md:text-start` |
| Transformación | `text-uppercase`, `text-lowercase`, `text-capitalize` |
| Decoración | `text-decoration-underline`, `text-decoration-line-through`, `text-decoration-none` |
| Interlineado | `lh-1`, `lh-sm`, `lh-md`, `lh-lg` |
| Ajuste | `text-wrap`, `text-nowrap`, `text-truncate`, `text-balance` |
| Familia | `font-monospace`, `font-body` |
| Encabezados | `h1`…`h6` como etiquetas o como clase (`<p class="h2">`) |
| Contenido largo | envuelve en `.prose` y todo el texto queda tipográficamente cuidado |

Sustituto del antiguo `display-1`: `class="fs-6xl fw-bold lh-1"`.
Sustituto del antiguo `lead`: `class="fs-lg fw-light"`.

### 5.2 Usar Google Fonts (o cualquier fuente)

**Paso 1:** en el `<head>`, ANTES del CSS de Bootstrap o después, da igual:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300..800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
```

**Paso 2:** dile a Bootstrap que la use (variables CSS):

```css
:root {
  --bs-body-font-family: "Inter", system-ui, sans-serif;
}
h1, h2, h3, .titulo {
  font-family: "Playfair Display", Georgia, serif;
}
```

**Paso 3 (opcional):** crea tus propias utilidades:

```css
.font-serif   { font-family: "Playfair Display", serif; }
.font-display { font-family: "Bebas Neue", sans-serif; letter-spacing: .03em; }
```

### 5.3 Parejas tipográficas que funcionan

| Títulos | Texto | Sensación |
|---|---|---|
| Playfair Display | Inter | Elegante / editorial |
| Space Grotesk | Inter | Tech / startup |
| Bebas Neue | Roboto | Deportivo / impacto |
| Fraunces | Work Sans | Cálido / artesanal |
| JetBrains Mono | IBM Plex Sans | Desarrollador |

### 5.4 Efectos de texto (CSS puro, combinable con Bootstrap)

```css
/* Texto con degradado */
.texto-degradado {
  background: linear-gradient(90deg, var(--bs-pink-500), var(--bs-violet-500), var(--bs-blue-500));
  -webkit-background-clip: text; background-clip: text; color: transparent;
}
/* Texto con contorno */
.texto-contorno { -webkit-text-stroke: 2px var(--bs-primary-fg); color: transparent; }
/* Sombra de neón */
.texto-neon { color: #fff; text-shadow: 0 0 6px var(--bs-cyan-400), 0 0 24px var(--bs-cyan-500); }
```

---

## Módulo 6 — Efectos ✨

> 👉 **Todo este módulo está en vivo en `leccion-05-efectos.html`**: cada efecto con su explicación, el resultado gráfico y el código CSS + HTML desplegado para copiar.

Hasta ahora Bootstrap te ha dado **estructura**. Los efectos hacen que una web se sienta **viva**. El módulo tiene dos partes: lo que **Bootstrap 6 ya trae** (sombras y estados `hover:`) y lo que **añades tú** con unas líneas de CSS.

### 6.1 Sombras de Bootstrap

```html
<div class="shadow-sm">…</div>  <!-- tarjetas en reposo -->
<div class="shadow">…</div>     <!-- tarjetas destacadas, menús -->
<div class="shadow-lg">…</div>  <!-- diálogos, paneles flotantes -->
<div class="shadow-xl">…</div>  <!-- el protagonista -->
```

🆕 **Sombras de color** (dos clases: tamaño + color):

```html
<div class="shadow-xl shadow-primary">…</div>
<div class="shadow-xl shadow-danger shadow-opacity-80">…</div>   <!-- intensidad 10…100 -->
```

Colores: `primary`, `accent`, `success`, `danger`, `warning`, `info`, `inverse`, `secondary`, `black`, `white`, `current`.
💡 Truco: `btn-solid theme-primary shadow-xl shadow-primary` → el botón parece que brilla.

### 6.2 Estados `hover:` de Bootstrap

Funcionan con las utilidades de enlaces y subrayados:

```html
<a class="underline-opacity-20 hover:underline-opacity-100">Subrayado que aparece</a>
<a class="underline-offset-1 hover:underline-offset-3">Subrayado que se separa</a>
```

### 6.3 Tu CSS siempre gana (capas `@layer`)

Bootstrap 6 mete sus estilos en capas. **El CSS fuera de capas gana siempre**, sin `!important`:

```css
.card-redonda { border-radius: 2rem; }   /* ✅ funciona */
```

⚠️ Trampa: también le gana a las utilidades. `class="texto-gris fg-primary"` sigue gris. Solución:

```css
@layer custom { .texto-gris-capa { color: var(--bs-gray-500); } }   /* ahora fg-primary sí manda */
```

### 6.4 Los 3 ingredientes

| Ingrediente | Para qué | Ejemplo |
|---|---|---|
| `transform` | QUÉ cambia | `translateY(-8px)`, `scale(1.1)`, `rotate(5deg)` |
| `transition` | CÓMO cambia | `transition: transform .25s ease;` (qué · cuánto · cómo) |
| `:hover` | CUÁNDO cambia | también `:active` y `:focus-visible` |

```css
.mi-tarjeta { transition: transform .25s ease; }       /* en el estado NORMAL */
.mi-tarjeta:hover { transform: translateY(-8px); }
```

⚠️ Si pones la `transition` dentro del `:hover`, es suave al entrar pero **vuelve de golpe** al salir.

### 6.5 Biblioteca de efectos hover

| Efecto | Idea clave |
|---|---|
| **Elevar** | `translateY(-8px)` + `box-shadow` más grande |
| **Zoom** | `overflow: hidden` en la tarjeta + `scale(1.12)` en la imagen (`.fx-zoom:hover img`) |
| **Inclinar 3D** | `perspective(600px) rotateX(6deg) rotateY(-8deg)` |
| **Destello** | Pseudo-elemento `::after` con una franja blanca que viaja de `translateX(-100%)` a `100%` |
| **Borde degradado** | Dos fondos: liso en `padding-box`, degradado en `border-box`, borde transparente |
| **Subrayado que crece** | `::after` con `scaleX(0 → 1)` y `transform-origin` que cambia de `right` a `left` |
| **Voltear** | `transform-style: preserve-3d` + `backface-visibility: hidden` + `rotateY(180deg)` |

```css
.fx-elevar { transition: transform .25s ease, box-shadow .25s ease; }
.fx-elevar:hover { transform: translateY(-8px); box-shadow: 0 1.25rem 2.5rem rgb(0 0 0 / .18); }

.fx-zoom { overflow: hidden; }
.fx-zoom img { transition: transform .6s cubic-bezier(.22, 1, .36, 1); }
.fx-zoom:hover img { transform: scale(1.12); }
```

### 6.6 Botones con vida

```css
/* Pulso: toma el color del tema del botón gracias a var(--bs-theme-bg) */
.btn-pulso { animation: pulso 2s infinite; }
@keyframes pulso {
  0%   { box-shadow: 0 0 0 0 color-mix(in oklch, var(--bs-theme-bg) 60%, transparent); }
  70%  { box-shadow: 0 0 0 16px transparent; }
  100% { box-shadow: 0 0 0 0 transparent; }
}
/* Presión */
.btn-presion { transition: transform .1s ease; }
.btn-presion:active { transform: scale(.94); }
```

### 6.7 Animaciones con `@keyframes`

`transition` va de A a B cuando algo cambia; `@keyframes` es para animaciones que van solas.

```css
@keyframes subir { from { opacity: 0; transform: translateY(40px); } }
.anim-subir { animation: subir .8s ease-out both; }
```

Propiedades clave: `animation-duration`, `animation-delay`, `animation-iteration-count: infinite`, `animation-fill-mode: both`, `animation-direction: alternate`.
**Cascada:** mismo efecto con `animation-delay` creciente (0s, .15s, .3s…).

### 6.8 Fondos espectaculares

```css
/* Degradado animado */
.degradado-vivo {
  background: linear-gradient(120deg, var(--bs-pink-500), var(--bs-amber-400), var(--bs-teal-500), var(--bs-violet-500));
  background-size: 300% 300%;
  animation: mover-fondo 10s ease infinite;
}
@keyframes mover-fondo { 50% { background-position: 100% 50%; } }

/* Cristal: solo luce sobre algo colorido */
.cristal {
  background: rgb(255 255 255 / .14);
  backdrop-filter: blur(14px) saturate(170%);
  border: 1px solid rgb(255 255 255 / .35);
}
```

También en la lección: burbujas difuminadas (`filter: blur(30px)` + `animation-delay` negativo) y fondo de puntos (`radial-gradient` repetido).

### 6.9 Aparecer al hacer scroll (sin JavaScript)

```css
.al-scroll {
  animation: entrar linear both;
  animation-timeline: view();             /* avanza con el scroll, no con el tiempo */
  animation-range: entry 0% cover 30%;
}
@keyframes entrar { from { opacity: 0; transform: translateY(50px); } }
```

Barra de lectura: lo mismo con `animation-timeline: scroll(root)` y `scaleX(0 → 1)`. Si el navegador no lo soporta, el contenido se ve sin animar.

### 6.10 Respeta a quien no quiere movimiento ♿

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation: none !important; transition: none !important; }
}
```

Para probarlo en Windows: Configuración → Accesibilidad → Efectos visuales → *Efectos de animación*. La lección tiene además un interruptor que lo simula.

### 6.11 Las 5 reglas de buen gusto

1. **Rápido:** 150–300 ms en hover y clics; 400–800 ms en entradas.
2. **Anima solo `transform` y `opacity`** (los demás van a tirones).
3. **`ease-out` para entrar, `ease-in` para salir**; `linear` solo para cosas infinitas. Favorito: `cubic-bezier(.22, 1, .36, 1)`. La “carrera de easings” de la lección te deja comparar todas.
4. **Menos es más.**
5. **Siempre `prefers-reduced-motion`.**

### 🎯 Mini-ejercicio

Una rejilla de tarjetas de producto que se elevan, con zoom en la imagen, botón con sombra de color y efecto de presión, que aparecen al hacer scroll y respetan el movimiento reducido. La solución (resultado + código) está al final de `leccion-05-efectos.html`.

---

## Módulo 7 — Personalización avanzada con Sass 🛠️ (nivel experto)

Cuando quieres cambiar Bootstrap **de raíz** (y quitar lo que no usas), compilas tú el Sass.

### 7.0 Los 3 niveles de personalización (ampliación, Lección 45)

> 👉 Lección práctica: `leccion-personalizacion.html` (con el laboratorio “diseña tu Bootstrap”).

Tres niveles, de más fácil a más potente: **variables CSS** (en el navegador) → **tu CSS con `@layer`** → **Sass** (al compilar). Empieza siempre por el 1.

| Quiero… | Nivel |
|---|---|
| Cambiar colores, fuente, radios, en toda la web o en una zona | Variables |
| Botón/tarjeta/tema que Bootstrap no trae | `@layer custom` / `helpers` |
| Que cambien utilidades (`p-5`, `rounded-7`), generar clases, quitar peso | Sass |

**Reglas de las capas:**
- Gana la **capa más alta**, da igual la especificidad (un `#id` en `custom` pierde contra `.p-1`).
- El CSS **sin capa** gana a todas, también a las utilidades. `@layer custom { … }` gana a los componentes pero deja ganar a las utilidades.
- El `:root` de Bootstrap va **sin capa** → tus variables globales, sin capa y después del `<link>`.

**Variables globales:** `--bs-radius-0…9`, `--bs-spacer-0…12`, `--bs-body-font-family`, `--bs-border-width`, `--bs-shadow-strength`…
```css
:root { --bs-radius-5: 0; --bs-border-width: 2px; --bs-body-font-family: Georgia, serif; }
```
- ⚠️ Las utilidades tienen valores fijos: `--bs-spacer-5` **no** cambia `p-5`.
- ⚠️ Si cambias el primary **en un contenedor**, repite las derivadas: `--bs-link-color`, `--bs-focus-ring-color`, `--bs-control-checked-bg`, `--bs-btn-input-bg`.

**Tokens por componente** (`--bs-btn-*`, `--bs-card-*`, `--bs-alert-*`…): el componente los redeclara en sí mismo, así que ponerlos en el padre **no** funciona; apunta al componente:
```css
@layer custom {
  .zona-promo .btn-solid { --bs-btn-border-radius: var(--bs-radius-pill); }
  .zona-promo .card      { --bs-card-box-shadow: var(--bs-box-shadow-lg); }
}
```

**Modos de color propios:**
```css
[data-bs-theme^="sepia"] { --bs-bg-body: light-dark(oklch(96% .025 85), oklch(23% .02 60));
  background-color: var(--bs-bg-body); color: var(--bs-fg-body); }
[data-bs-theme="sepia"]       { color-scheme: light; }
[data-bs-theme="sepia-noche"] { color-scheme: dark; }
```

**Sass:** en los `.scss` los tokens van **sin** `--bs-` (`--primary-base`); el prefijo lo añade PostCSS en el build oficial. Los mapas se **fusionan** (pasa solo lo que cambia; `null` borra; en `$theme-colors` la fusión es de un nivel). Componentes a la carta con `@forward "bootstrap/scss/card";`. Optimiza el JS importando solo lo que usas: `import { Dialog } from 'bootstrap'`.

### 7.1 Estructura de proyecto

```
mi-proyecto/
├─ package.json
├─ scss/
│  └─ main.scss
├─ css/          ← aquí sale el CSS compilado
└─ index.html
```

### 7.2 `scss/main.scss`

```scss
// En v6 siempre @use (nunca @import)
@use "bootstrap/scss/bootstrap" as bs with (
  // Cambia un tono base y TODA su escala se regenera
  $blue: oklch(58% 0.21 265),

  // Escalas globales: de aquí salen --spacer-0…12 y --radius-0…9
  // (ojo: NO existe ningún token --border-radius)
  $spacer: 1rem,
  $radius: .75rem,

  // Añadir un color nuevo a la paleta (genera --slate-050 … --slate-975)
  $colors: (
    "slate": oklch(55% 0.04 250),
  ),

  // Añadir un tema semántico nuevo (genera .theme-marca, .bg-marca, .fg-marca…)
  $theme-colors: (
    "marca": (
      "base": var(--orange-500),
      "fg": light-dark(var(--orange-600), var(--orange-400)),
      "fg-emphasis": light-dark(var(--orange-800), var(--orange-300)),
      "bg": var(--orange-500),
      "bg-subtle": light-dark(var(--orange-100), var(--orange-900)),
      "bg-muted": light-dark(var(--orange-200), var(--orange-800)),
      "border": light-dark(var(--orange-300), var(--orange-600)),
      "focus-ring": color-mix(in oklch, var(--orange-500) 50%, var(--bg-body)),
      "contrast": var(--white)
    )
  )
);

// Tu propio código (un solo @use por archivo: ya lo tienes arriba como "bs")
.hero { padding: 2rem; @media (width >= 768px) { padding: 6rem; } }
```

> En Sass los tokens van **sin** el prefijo `--bs-`; el CSS del CDN los lleva **con** prefijo porque pasa por PostCSS.

### 7.3 Compilar

`package.json`:

```json
{
  "scripts": {
    "css": "sass --load-path=node_modules scss/main.scss css/main.css && postcss css/main.css --use autoprefixer -r",
    "watch": "sass --watch --load-path=node_modules scss/main.scss css/main.css"
  }
}
```

```powershell
npm run watch
```

### 7.4 Importar solo el JavaScript que usas

```js
import { Tooltip, Dialog } from 'bootstrap'   // con Vite/Webpack/Parcel: tree-shaking automático
```

### 7.5 Las capas CSS (`@layer`) de v6

Orden: `colors, config, root, reboot, layout, content, forms, components, custom, helpers, utilities`.
Tu CSS **fuera de capas** gana siempre. Si quieres que tus estilos convivan con las utilidades (que una utilidad pueda sobrescribirlos), mételos en `@layer custom { … }`.

---

## Módulo 8 — Proyecto final 🏆

Abre `proyecto-final.html`: una landing page completa (navbar responsive con drawer, hero con degradado animado, tarjetas con hover, precios, testimonios, FAQ con acordeón, formulario en diálogo, footer, modo oscuro y fuente personalizada).

**Tu misión:** cópiala como `mi-landing.html` y conviértela en la web de un negocio inventado (una cafetería, un gimnasio, tu portfolio). Cambia colores de marca, fuentes, textos, imágenes y añade una sección nueva.

---

## Módulo 9 — Chuleta y retos 📝

### Chuleta rápida

```
LAYOUT     container · row · col · md:col-6 · g-4 · row-cols-3 · offset-2
ESPACIO    m/p + t/b/s/e/x/y + 0-12  →  mt-5, px-8, py-12, mx-auto
FLEX       d-flex · justify-content-between · align-items-center · gap-4 · flex-column
DISPLAY    d-none · md:d-block · d-grid
BOTONES    btn-solid|outline|subtle|text + theme-* + btn-sm|btn-lg
COLOR      fg-* · bg-* · bg-subtle-* · fg-contrast-* · bg-gradient · bg-opacity-50
TEXTO      fs-xs…6xl · fw-light…bold · text-center · text-uppercase · lh-1
BORDES     border · border-primary · rounded-0…9 · rounded-pill · rounded-circle
SOMBRAS    shadow-sm|shadow|lg|xl · shadow-primary · shadow-opacity-30
POSICIÓN   position-relative|absolute|sticky-top · top-0 · start-50 · translate-middle
MODO       data-bs-theme="dark|light"
ESTADO     hover:underline-opacity-100 · hover:underline-offset-3 · print:d-none
```

### Retos (de menos a más) 🎯

1. **Tarjeta de perfil**: foto redonda, nombre, cargo, 3 botones sociales. Centrada en la pantalla.
2. **Galería responsive**: 1 columna en móvil, 2 en tablet, 4 en escritorio, con zoom al hover.
3. **Tabla de precios**: 3 planes, el del medio destacado con `shadow-xl shadow-primary` y un badge “Popular”.
4. **Modo oscuro**: añade a tu galería un botón que alterne claro/oscuro y recuerde la elección con `localStorage`.
5. **Tema de marca**: crea `.theme-marca` con tu color favorito en `oklch()` y úsalo en botones, alertas y badges.
6. **Dashboard**: navbar + barra lateral en `drawer` (móvil) + grid de 4 tarjetas de estadísticas + tabla.
7. **Experto**: monta el proyecto con npm + Sass, añade un tono a `$colors`, un tema a `$theme-colors` y compila tu propio Bootstrap.

### Recursos

- Documentación oficial v6: https://getbootstrap.com/docs/6.0/
- Iconos (encajan perfecto): https://icons.getbootstrap.com/
- Fuentes: https://fonts.google.com/
- Selector de colores oklch: https://oklch.com/

---

# 📚 Módulos ampliados

## Módulo 10 — Grid a fondo 🔲

> 👉 Lección práctica: `leccion-grid.html` (con visor de breakpoint en vivo y laboratorio de layouts).

El grid reparte la página en **12 franjas** (12 se divide entre 1, 2, 3, 4, 6 y 12: mitades, tercios, cuartos y sextos exactos).

### Las tres piezas
```html
<div class="container">          <!-- ancho máximo + centrado -->
  <div class="row">               <!-- flex + wrap + gap -->
    <div class="col-8">…</div>    <!-- el contenido va en las columnas -->
    <div class="col-4">…</div>
  </div>
</div>
```
- Los hijos de `.row` miden **100 %** por defecto; si las columnas suman más de 12, lo que no cabe baja de línea.
- Las columnas de una fila tienen la misma altura (stretch): `h-100` en las tarjetas las iguala.

### Contenedores (anchos reales)
| Desde | 0 | 576 | 768 | 1024 | 1280 | 1536 |
|---|---|---|---|---|---|---|
| `container` | 100 % | 540 | 720 | 960 | 1200 | 1440 |
| `container-fluid` | 100 % | 100 % | 100 % | 100 % | 100 % | 100 % |

`md:container`, `lg:container`… = 100 % hasta ese breakpoint. `container-sm` (v5) **no existe**.

### Breakpoints (mobile-first: “a partir de”)
| Prefijo | (ninguno) | `sm:` | `md:` | `lg:` | `xl:` | `2xl:` |
|---|---|---|---|---|---|---|
| Desde | 0 | 576 px | 768 px | 1024 px | 1280 px | 1536 px |

`md:col-6 lg:col-3` → 100 % en móvil, mitad desde 768 px, un cuarto desde 1024 px.

### Tipos de columna
- `col` → partes iguales · `col-1…12` → N franjas · `col-auto` → lo que mida el contenido.
- `row-cols-1…6` / `row-cols-auto` en la fila → nº de hijos por línea (`row-cols-1 sm:row-cols-2 lg:row-cols-3`).
- `offset-1…11` (quitar: `md:offset-0`), `ms-auto`, `me-auto`, `mx-auto`.
- En la fila: `align-items-*`, `justify-content-*`; en la columna: `align-self-*`, `order-first|0…5|last`.

### Gutters
- `g-N` (ambos), `gx-N`, `gy-N`, `g-0`; escala 0–12 (`g-4` = .75rem, `g-7` = 1.5rem).
- Por defecto **gx = 1.5rem y gy = 0**: en móvil las columnas apiladas quedan pegadas → usa `g-4`.
- v6 usa `gap`: sin márgenes negativos ni padding en las columnas.

### Anidar
Dentro de una columna, una nueva `.row` (sin container) vuelve a tener 12 franjas sobre el ancho de esa columna.

### `.grid` (CSS Grid)
```html
<div class="grid">                       <!-- 12 cols, gap 1.5rem -->
  <div class="g-col-12 md:g-col-4">…</div>
  <div class="g-col-3 g-start-10">…</div>
</div>
```
- Variables `--bs-columns`, `--bs-gap`; utilidades `grid-cols-1|2|3|4|6`, `grid-cols-fill`.
- ⚠️ `md:g-col-*` y `md:g-start-*` son **container queries**: miran el ancho del `.grid`, no el de la ventana.
- Usa `row`/`col` para el esqueleto de la página y `.grid` para componentes que se adaptan a su hueco.

---

## Módulo 11 — Utilidades a fondo 🧰

> 👉 Lección práctica: `leccion-utilidades.html` (Lección 4, con laboratorio de caja).

Una **utilidad** es una clase que hace una sola cosa (casi siempre una propiedad CSS). Bootstrap 6 las pone en la **última capa** (`utilities`), así que ganan a los componentes sin `!important`.

### Cómo se leen
`md:pt-5` → *desde md* · **p**adding · **t**op · paso **5** (1rem).
Lados: `t` arriba, `b` abajo, `s` inicio, `e` final, `x` horizontal, `y` vertical (propiedades lógicas: se invierten con `dir="rtl"`).

### Escala de espaciado (m, p, gap, space)
| Paso | 1 | 2 | 3 | 4 | **5** | 6 | 7 | 8 | 9 | 10 | 11 | 12 |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| rem | .25 | .375 | .5 | .75 | **1** | 1.25 | 1.5 | 1.75 | 2 | 2.25 | 2.5 | 3 |

- `mx-auto` centra un bloque **con ancho**. Márgenes negativos: solo `ms--1|-2`, `me--1|-2`.
- `gap-*` (padre flex/grid), `space-x|y-*` (margen entre hijos, sin flex), `divide-x|y` (borde entre hijos), `vr` (línea vertical).

### Tamaños
- `w-1…12` = **1–12rem** (¡`w-5` ≠ `p-5`!), `w-25|50|75|100`, `w-auto|min|max|fit`.
- `h-25|50|75|100` (el padre necesita altura), `min-w-0` (deja encoger a un hijo flex).
- `vh-100`, `min-dvh-100` (mejor en móvil).

### Bordes y redondeo
```html
<div class="border border-2 border-primary rounded-9">…</div>
```
- Lados: `border-top|end|bottom|start|x|y` y `-0`. Grosor `border-1…5`, `border-keyline` (0.5px).
- Colores: `border-{tema}`, `border-subtle`, `border-emphasized`, `border-opacity-*`.
- `rounded-0…9`, `rounded`, `rounded-pill`, `rounded-circle`; lados `rounded-top|end|bottom|start-*`.

### Display y visibilidad
| Quiero… | Clases |
|---|---|
| Solo móvil | `md:d-none` |
| Desde tablet | `d-none md:d-block` (o `md:d-flex`) |
| Ocultar dejando hueco | `invisible` |
| Ocultar pero que lo lea el lector | `visually-hidden` |

### Posición
```html
<span class="position-relative d-inline-block">
  <img class="w-4 ratio-1x1 object-fit-cover rounded-circle" src="…" alt="">
  <span class="position-absolute top-0 start-100 translate-middle badge theme-danger rounded-pill">3</span>
</span>
```
- `top|bottom|start|end-0|50|100`, `translate-middle(-x|-y)`, `sticky-top`, `fixed-top`.
- `z-n1…3` y `z-menu|sticky|fixed|drawer|dialog|popover|tooltip|toast`.

### Medios e interacción
- `ratio-16x9 w-100` en un `<iframe>` = vídeo responsive (en v6 ya no hay envoltorio `.ratio`).
- `object-fit-cover|contain|…`, `float-start|end` + `d-flow-root` en el padre.
- `overflow(-x|-y)-*`, `text-truncate`, `opacity-*`, `pe-none` (¡no confundir con `pe-5` = padding-end!), `user-select-all`, `stretched-link`.

### Cuándo crear tu clase
Si repites 8–10 utilidades en muchos sitios, crea un componente en `@layer custom { }`: las utilidades seguirán pudiendo ajustarlo.

---

## Módulo 12 — Formularios a fondo 📝

> 👉 Lección práctica: `leccion-formularios.html` (Lección 6, con constructor de campos).

### Anatomía de un campo
```html
<div class="form-field">
  <label for="email" class="form-label">Email</label>
  <input type="email" class="form-control" id="email" name="email"
         aria-describedby="emailAyuda emailError" required>
  <small class="form-text" id="emailAyuda">Te enviaremos la confirmación.</small>
  <div class="invalid-feedback" id="emailError">Al email le falta el dominio.</div>
</div>
```
- `for` = `id` (clic en la etiqueta y lectores de pantalla). `name` = lo que viaja al servidor (sin `name` no se envía).
- `form-control` sirve para `input`, `textarea` **y `select`** (en v6 no existe `form-select`). Tamaños: `form-control-sm`, `form-control-lg`.

### El `type` correcto
| Dato | Marcado |
|---|---|
| Email | `type="email" autocomplete="email"` |
| Teléfono | `type="tel" autocomplete="tel"` |
| C.P., DNI, códigos | `type="text" inputmode="numeric" pattern="…"` (¡no `number`!) |
| Cantidades | `type="number" min max step` |
| Contraseña | `type="password" autocomplete="current-password|new-password"` |

### Check, radio y switch
```html
<div class="form-field"><input type="checkbox" id="a" class="check"><label for="a">Acepto</label></div>
<div class="form-field"><input type="radio" id="b" name="envio" class="radio"><label for="b">Exprés</label></div>
<div class="form-field"><div class="switch"><input type="checkbox" id="c" role="switch" switch></div><label for="c">Avisos</label></div>
```
Tamaños `check-sm|lg`, `radio-sm|lg`, `switch-sm|lg`; color con `theme-*`. Grupos: `fieldset.form-group` + `legend.form-label`; tarjetas: `form-field-card`.

### Añadidos al campo
- **Input group:** `input-group` > `input-group-text` / botón `input-group-btn` + `form-control`.
- **Form adorn:** `label.form-control.form-adorn` > `span.form-adorn-icon` + `input.form-ghost`; `form-adorn-end` lo pone al final.
- **Etiqueta flotante:** `div.form-floating` > `label` **antes** del input + `placeholder` obligatorio.

### Componentes JS de formulario (se inician solos)
| Componente | Marcado mínimo |
|---|---|
| Range | `div.form-range[data-bs-bubble]` > `input.form-range-input` |
| OTP | `div.otp[data-bs-otp]` > `input.otp-input[maxlength=6][autocomplete=one-time-code]` |
| Fuerza | `div.strength[data-bs-strength]` > 4× `div.strength-segment` |
| Combobox | `button.form-control.combobox-toggle[data-bs-toggle=combobox][data-bs-name]` + `div.menu` |
| Datepicker | `input.form-control[data-bs-toggle=datepicker][data-bs-locale=es-ES]` |

Opciones por JS (no hay `window.bootstrap`, se importa):
```js
import { Range, Strength } from 'https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js'
new Range(el, { bubble: true, formatter: v => `${v} €` })
```

### Estados
| | `disabled` | `readonly` |
|---|---|---|
| Foco | No | Sí |
| Se envía | **No** | Sí |

### Validación
```html
<form data-bs-validate novalidate> … <div class="invalid-feedback">Mensaje útil</div> </form>
```
- `novalidate` quita los globitos del navegador; `data-bs-validate` activa los estilos con `:user-invalid`.
- Errores del servidor: `is-invalid` / `is-valid` + `aria-invalid="true"`.
- Reglas propias: `campo.setCustomValidity('mensaje')` / `setCustomValidity('')`.
- 🔒 Validar en el navegador ayuda al usuario; la seguridad está en el servidor.

---

## Módulo 13 — Navegación y contenido 🧭

> 👉 Lección práctica: `leccion-navegacion-contenido.html` (Lección 7, con constructor de tablas).

### Navbar
Estructura: `nav.navbar` > `.container-fluid` > `.navbar-brand` + `.navbar-toggler` + `dialog.drawer` (con `.navbar-nav` dentro).

```html
<nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Marca</a>
    <button class="btn-icon navbar-toggler" data-bs-toggle="drawer" data-bs-target="#menu" aria-label="Abrir menú">
      <span class="navbar-toggler-icon" aria-hidden="true"></span></button>
    <dialog class="drawer drawer-end" id="menu">…<div class="drawer-body">
      <ul class="nav navbar-nav me-auto">…</ul></div></dialog>
  </div>
</nav>
```

- `md:navbar-expand` usa **container queries**: se expande según el ancho de la propia navbar, no el de la ventana. Con `navbar-expand` a secas nunca se pliega.
- Color: `bg-*` + `data-bs-theme="dark|light"` (siempre juntos). `navbar-translucent` = cristal esmerilado.
- Posición: `sticky-top` (recomendada), `fixed-top` / `fixed-bottom` (necesitan padding en el body), `sticky-bottom`.
- Menú dentro: `<button class="nav-link" data-bs-toggle="menu">` + `div.menu`. Buscador: `form role="search"`.

### Nav, NavOverflow y pestañas
| Clase | Efecto |
|---|---|
| `nav-tabs` / `nav-pills` / `nav-underline` | Pestañas, segmentado, subrayado |
| `nav-pills-vertical` | Píldoras en columna |
| `nav-fill` / `nav-justified` | Ancho proporcional / todos iguales |
| `div.nav-overflow[data-bs-toggle="nav-overflow"]` | Lo que no cabe va a un menú "Más" |

- Pestañas dinámicas: botones con `data-bs-toggle="tab"` y `data-bs-target`, más `.tab-content` > `.tab-pane show active`.
- Roles: `tablist`, `tab` (+ `aria-selected` / `aria-controls`), `tabpanel`. Teclado: flechas, Inicio y Fin.
- Si los enlaces van a otras páginas, **no** pongas roles de pestaña: usa `aria-current="page"`.

### Breadcrumb, paginación, stepper y list group
- Migas: `nav[aria-label] > ol.breadcrumb > li.breadcrumb-item > a.breadcrumb-link`, con `li.breadcrumb-divider` entre ellas.
- Paginación: `ul.pagination(-sm|-lg) > li.page-item(.active|.disabled) > a.page-link`. Admite `theme-*`.
- Stepper: `ol.stepper > li.stepper-item.active`, `stepper-horizontal`, `md:stepper-horizontal` (padre `contains-inline`).
- List group como menú: `a.list-group-item.list-group-item-action`, `-flush`, `-numbered`, `-horizontal`.

### ScrollSpy
```html
<nav id="indice" class="nav nav-pills nav-pills-vertical">…<a class="nav-link" href="#s1">…</nav>
<div data-bs-spy="scroll" data-bs-target="#indice" data-bs-smooth-scroll="true"
     tabindex="0" style="height:16rem; overflow-y:auto">…<h4 id="s1">…</div>
```
Necesita altura fija y que cada `href` apunte a un `id` real. Tras cambiar el DOM, llama a `refresh()`.

### Reboot
Normaliza los estilos del navegador: `border-box` en todo, solo `margin-bottom`, fuente y colores en el body, `code/kbd` monoespaciados, tablas con `border-collapse`, `accent-color` primario.

### Tablas
| Clase | Uso |
|---|---|
| `table` | Base obligatoria |
| `table-striped`, `table-striped-columns`, `table-hover`, `table-active` | Acentos |
| `table-bordered`, `table-borderless`, `table-sm`, `table-group-divider`, `caption-top` | Bordes y tamaño |
| `theme-*` en table/tr/td | Colores (sustituye a `table-primary` de v5) |
| `table-responsive`, `md:table-responsive` | Scroll horizontal |
| `md:table-stacked` + `data-cell` | Filas apiladas como fichas |
| `table-card` | Aspecto de tarjeta |

Usa `th scope` y `caption`. Las tablas son para datos, nunca para maquetar.

### Imágenes y contenido
- `img-fluid`, `img-thumbnail`, `rounded-*`. Pon siempre `alt`, `width` y `height`.
- `figure.figure` + `figcaption.figure-caption`.
- `ratio-1x1|4x3|16x9|21x9` en el propio elemento + `object-fit-cover|contain|…`.
- Avatares: `span.avatar(-xs…-xl) > img.avatar-img`, `avatar-status status-online`, `avatar-stack`.
- Texto: `list-unstyled`, `list-inline`, `figure.blockquote` + `figcaption.blockquote-footer`, `mark`, `small`, `abbr.initialism`, `kbd`, `.vr`.

---

## Módulo 14 — Componentes interactivos y JavaScript ⚡

> 👉 Lección práctica: `leccion-javascript.html` (Lección 8, con registro de eventos en vivo).

### Cómo se carga
El JS de Bootstrap 6 es un **módulo ESM** (incluye Floating UI) que va al final del `<body>` con `type="module"`. Activa la **API de datos** (`data-bs-*`) y **exporta** las clases (`Dialog`, `Drawer`, `Menu`, `Tooltip`, `Popover`, `Toast`, `Collapse`, `Alert`, `Button`, `Toggler`, `Carousel`…).

### API de datos vs API JS
| Atributo | Para qué |
|---|---|
| `data-bs-toggle="X"` | Este botón controla un componente X |
| `data-bs-target="#id"` | Cuál |
| `data-bs-dismiss="X"` | Ciérrame (dialog, drawer, alert, toast) |

```html
<script type="module">
  import { Dialog } from '.../bootstrap.bundle.min.js'
  const d = Dialog.getOrCreateInstance('#miDialogo', { backdrop: 'static' })
  await d.show()   // show/hide devuelven promesas
</script>
```
- `getOrCreateInstance` → reutiliza o crea (usa siempre este). `getInstance` → solo consulta.
- Opciones: `data-bs-config` (JSON) < `data-bs-opcion` < objeto JS. Se leen **al crear** la instancia.

### Eventos
`show.bs.X` (cancelable) → `shown.bs.X` → `hide.bs.X` (cancelable) → `hidden.bs.X`.
```js
el.addEventListener('hidden.bs.dialog', () => form.reset())
el.addEventListener('hide.bs.dialog', e => { if (sinGuardar) e.preventDefault() })
```

### Componentes clave
| Componente | Lo esencial |
|---|---|
| Dialog | `<dialog class="dialog">`; `dialog-sm/lg/xl/fullscreen`, `md-down:dialog-fullscreen`, `dialog-scrollable`; opciones `backdrop` (`static`), `keyboard`, `modal` |
| Drawer | `<dialog class="drawer drawer-start/end/top/bottom">`, `drawer-sheet`; opciones `backdrop`, `keyboard`, `scroll`; responsive `lg:drawer` |
| Menu | botón + `.menu` hermano; `menu-item`, `menu-header`, `menu-divider`, `.submenu`; `data-bs-placement`, `data-bs-auto-close="outside"` |
| Tooltip / Popover | `data-bs-title` / `data-bs-content`; `placement`, `trigger`, `html` (sanitizado); inicialízalos con `getOrCreateInstance` |
| Toast | oculto hasta `show()`; `autohide`, `delay`; dentro de `toast-container position-fixed bottom-0 end-0 p-3` |
| Collapse | `data-bs-toggle="collapse"`; acordeón con `data-bs-parent` |
| Button | `data-bs-toggle="button"` alterna `active` + `aria-pressed` |
| Toggler | `data-bs-toggle="toggler"`; en el destino `data-bs-attribute` + `data-bs-value` |
| Carousel | scroll-snap nativo; `data-bs-slide`, `data-bs-slide-to`, `data-bs-autoplay="true"` + botón de pausa |

### Buenas prácticas
- Disparadores = `<button type="button">`; `aria-labelledby` en diálogos; `aria-label` en botones de icono.
- No inicialices dos veces; antes de borrar un elemento, `dispose()`.
- `textContent`, nunca `innerHTML` con datos del usuario. Autoplay solo con botón de pausa.

---

## Módulo 15 — Accesibilidad, rendimiento y buenas prácticas ♿

> 👉 Lección práctica: `leccion-accesibilidad.html` (Lección 46, con comprobador de contraste, auditor y checklist).

Una web está terminada cuando la puede usar todo el mundo, carga rápido y se puede mantener.

### Por qué importa
- 1 de cada 6 personas tiene una discapacidad importante, y todos pasamos por limitaciones temporales (una muñeca escayolada) o situacionales (el móvil a pleno sol).
- **Ley:** el Acta Europea de Accesibilidad (Directiva 2019/882; en España, Ley 11/2023) se aplica desde el 28/06/2025. Referencia técnica: EN 301 549 → **WCAG nivel AA**.
- Principios WCAG (POUR): perceptible, operable, comprensible, robusto.

### HTML semántico y encabezados
- `header`, `nav` (con `aria-label` si hay varios), un solo `main`, `section`, `article`, `aside`, `footer`.
- La etiqueta da el significado; la clase, el aspecto: `<nav class="navbar">`, no `<div class="navbar">`.
- Un `h1` y sin saltos de nivel. El tamaño se cambia con `fs-*`: `<h2 class="fs-lg">`.
- `<a href>` lleva a otro sitio; `<button type="button">` hace algo aquí. Nunca un `div onclick`.

### Contraste
| Qué | AA | AAA |
|---|---|---|
| Texto normal | 4.5:1 | 7:1 |
| Texto grande (≥24px, o ≥18,7px en negrita) | 3:1 | 4.5:1 |
| Iconos, bordes, foco | 3:1 | — |

- Parejas con mucho contraste: `bg-subtle-X` + `fg-emphasis-X`, `bg-warning` + `fg-contrast-warning`.
- ⚠️ En 6.0.0-alpha.2, el blanco sobre `bg-primary` o `bg-success` da ~3,6:1 y ~2,8:1. **Mide siempre** (DevTools → selector de color → *Contrast ratio*).
- No dependas solo del color: añade texto o un icono.

### Foco y teclado
- Nunca `outline: none` sin un sustituto. `focus-ring` (+ `theme-*`) añade el anillo a elementos caseros.
- El orden del Tab es el del HTML. `tabindex="0"` / `"-1"` sí; positivos, nunca.
```html
<a class="visually-hidden-focusable" href="#contenido">Saltar al contenido</a>
<main id="contenido">…</main>
```

### Imágenes, iconos, formularios y ARIA
- `alt` descriptivo; `alt=""` si es decorativa. Botón de icono: `aria-label="Buscar"` + `<svg aria-hidden="true">`.
- `visually-hidden`: oculto a la vista y leído por el lector. `aria-hidden="true"`: lo contrario. `d-none`: oculto para todos.
- Errores de formulario: `aria-invalid="true"` + `aria-describedby` + `is-invalid`/`invalid-feedback`.
- **Regla nº 1 de ARIA:** si existe HTML nativo, úsalo. ARIA cambia lo que se anuncia, no el comportamiento.

### Preferencias del usuario
```css
@media (prefers-reduced-motion: no-preference) { .rebote { animation: … } }
@media (prefers-contrast: more) { .tarjeta { border: 2px solid currentColor } }
```

### Cómo probar
1. Solo con teclado (Tab, Enter, Espacio, flechas, Esc).
2. Lector de pantalla: Narrador (`Ctrl+Win+Enter`) o NVDA.
3. Lighthouse y axe DevTools. Un 100 no garantiza que la web sea accesible.

### Rendimiento, código limpio y SEO
- Imágenes a su tamaño, `srcset`/`sizes`, `width`+`height`, `loading="lazy"` (no en la imagen principal), AVIF/WebP.
- Fuentes con `preconnect` + `display=swap`. Scripts con `defer` o `type="module"`.
- No pelees con `!important`: crea `.theme-tuya` y mete tu CSS en `@layer custom`. Usa git.
- `<html lang="es">`, `title` único (~60 caracteres), `meta description` (~155), `og:*`, favicon.

---

## Módulo 16 — Hero profesional 🦸

> 👉 Lección práctica: `leccion-hero.html` (Lección 14, con generador de heroes).

El **hero** es el bloque grande de la primera pantalla: el escaparate de tu web. En ~5 segundos debe responder **¿qué es?, ¿es para mí?, ¿qué hago ahora?**

### Anatomía que convierte
| Pieza | Para qué |
|---|---|
| Etiqueta (eyebrow) | Contexto en 2–4 palabras (`badge badge-subtle badge-lg theme-* rounded-pill`) |
| Titular (`h1`, único) | La promesa. 4–10 palabras |
| Subtítulo | 1–2 frases: el cómo o la duda principal (`fs-lg fg-2`) |
| CTA principal + secundario | Uno `btn-solid`, el otro `btn-outline`/`btn-text` |
| Prueba social | Avatares, estrellas, logos, garantía |
| Visual | Foto, captura o ilustración |

### Copywriting
- Fórmulas: **resultado + tiempo**, **problema → solución**, **X sin Y**.
- Botón = **verbo + beneficio** ("Empieza gratis", no "Enviar"). Microtexto debajo: "Sin tarjeta · Cancela cuando quieras".

### Jerarquía
- `fs-5xl`/`fs-6xl` ya son fluidos (`clamp()`); `fs-6xl` nunca baja de 60 px (cuidado en móvil).
- Ancho de línea: titular ~20ch, texto ~60ch (`.medida-titular { max-width: 20ch; }`).
- Con texto centrado: `text-center` (texto) + `mx-auto` (la caja). Un solo botón protagonista.

### Los 8 tipos
Centrado · Split (`row align-items-center g-8` + `lg:col-6`) · Foto + velo · Vídeo · Degradado mesh · Producto en marco · Formulario (`input-group`) · Minimalista tipográfico.

### Foto de fondo con contraste garantizado
```html
<section class="position-relative z-0 overflow-hidden d-flex align-items-center min-dvh-100 py-12 fg-body" data-bs-theme="dark">
  <img src="hero.jpg" srcset="hero-800.jpg 800w, hero-1600.jpg 1600w" sizes="100vw"
       width="1600" height="900" alt="" fetchpriority="high"
       class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-n1">
  <div class="position-absolute top-0 start-0 w-100 h-100 hero-velo z-n1"></div>
  <div class="container">…</div>
</section>
```
`data-bs-theme="dark"` adapta textos, badges y botones al fondo oscuro.

### Responsive
- Mobile-first; en móvil, primero el texto (o `order-first lg:order-last` si el producto es la imagen).
- **`min-dvh-100`**, no `vh-100`: `vh` ignora la barra del navegador móvil y además fija la altura.
- Pantalla completa solo en heroes inmersivos; en el resto, `py-12`.

### Rendimiento (LCP < 2,5 s)
- La imagen del hero suele ser el LCP: `fetchpriority="high"`, **sin** `loading="lazy"`, `width`/`height`, `srcset`/`sizes`, `<picture>` AVIF/WebP, `<link rel="preload" as="image">` si es fondo CSS.
- Nunca animes el LCP desde `opacity: 0`.

### Accesibilidad
- Un solo `h1`; contraste ≥ 4,5:1 (velo sobre fotos); `alt=""` si la imagen es decorativa.
- `<a>` si navega, `<button>` si actúa. Vídeo con botón de pausa; animaciones dentro de `prefers-reduced-motion: no-preference`.
- ⚠️ En 6.0.0-alpha.2, blanco sobre `btn-solid theme-primary` ≈ 3,6:1. Solución: `:root { --bs-primary-bg: var(--bs-blue-700); }` o `btn-solid theme-inverse`.

### Animación de entrada
Corta (400–700 ms), escalonada (`animation-delay: calc(var(--orden) * 90ms)`), solo `transform`/`opacity`, una vez, y el titular solo con `translate`.

---

## Módulo 17 — Carrusel de imágenes 🎠

> 👉 Lección práctica: `leccion-carrusel.html` (Lección 15, con configurador, miniaturas y lightbox).

### Cuándo usarlo (y cuándo no)
- ✅ Cuando el usuario **quiere** ver más del mismo tipo: galería de producto, fotos de un piso, portfolio, testimonios, tarjetas relacionadas.
- ❌ Para el hero de portada con varios mensajes: casi nadie pasa de la 1ª diapositiva (estudio de Notre Dame: ~1 % de clics, ~84 % en la primera) y parece publicidad (*banner blindness*).

### Cómo funciona en v6
`.carousel-inner` es una fila con **scroll horizontal nativo** + `scroll-snap`. Un `IntersectionObserver` decide la `.active`. Resultado: táctil y trackpad gratis, varias visibles, funciona incluso sin JS.
Ya **no existen**: `carousel-control-prev/next`, `carousel-caption`, `data-bs-ride`, `data-bs-wrap`, `slide`.

### Marcado mínimo
```html
<div id="galeria" class="carousel" role="region" aria-roledescription="carrusel" aria-label="Fotos">
  <div class="carousel-inner rounded-5">
    <div class="carousel-item active"><img src="1.jpg" width="1200" height="800" class="d-block w-100 h-auto" alt="…"></div>
    <div class="carousel-item"><img src="2.jpg" width="1200" height="800" class="d-block w-100 h-auto" alt="…" loading="lazy"></div>
  </div>
  <div class="d-flex justify-content-between align-items-center">
    <button class="btn-icon btn-sm" type="button" data-bs-target="#galeria" data-bs-slide="prev">
      <span class="carousel-icon-prev" aria-hidden="true"></span><span class="visually-hidden">Anterior</span>
    </button>
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#galeria" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto 1"></button>
      <button type="button" data-bs-target="#galeria" data-bs-slide-to="1" aria-label="Foto 2"></button>
    </div>
    <button class="btn-icon btn-sm" type="button" data-bs-target="#galeria" data-bs-slide="next">…</button>
  </div>
</div>
```
- Controles **encima** de la foto: `carousel-overlay` + `.carousel-overlay-controls`.
- ⚠️ Bootstrap solo crea la instancia con `data-bs-autoplay="true"` o al primer clic: inicialízalos al cargar (`Carousel.getOrCreateInstance(el)`) para que funcionen teclado e indicadores al deslizar.

### Opciones (data-bs-* o JS)
| Opción | Por defecto | Notas |
|---|---|---|
| `autoplay` | `false` | `data-bs-autoplay="true"` |
| `interval` | `5000` | también en una `.carousel-item` |
| `ends` | `"loop"` | `loop` · `wrap` · `stop` (desactiva la flecha) |
| `pause` | `"hover"` | o `false` |
| `keyboard` | `true` | ← → con el foco dentro |

### Diseño
- `carousel-fade`: fundido. `carousel-center` (activa centrada) y `carousel-auto` (ancho de cada foto).
- Varias visibles: `--bs-carousel-items`, `--bs-carousel-items-gap`, `--bs-carousel-items-peek`.
- Misma proporción: `ratio-4x3`/`ratio-16x9` + `object-fit-cover` (ambiente) o `object-fit-contain` (producto) + `h-auto`.

### Accesibilidad
- Autoplay ⇒ **botón obligatorio** `carousel-control-play-pause` (WCAG 2.2.2). Pausar al pasar el ratón no basta.
- Tú pones: `role="region" aria-roledescription="carrusel" aria-label`, `role="group" aria-label="2 de 5"` en cada diapositiva, `alt`, texto de las flechas.

### API y eventos
```js
const c = Carousel.getOrCreateInstance(el)
c.next(); c.prev(); c.to(3); c.cycle(); c.pause(); c.dispose()
el.addEventListener('slid.bs.carousel', e => contador.textContent = `${e.to + 1} / ${total}`)
```
`slide` (cancelable) no se dispara al deslizar con el dedo; `slid` siempre. Lightbox: `dialog dialog-fullscreen` con un carrusel dentro; en `show.bs.dialog` lee `event.relatedTarget.dataset`.

### Rendimiento
`width`/`height` siempre · `loading="lazy"` en todas **menos la primera** · `srcset` + `sizes` · WebP/AVIF < 200 KB · pocas diapositivas.

---

## Módulo 18 — Sliders de imágenes 🖼️

> 👉 Lección práctica: `leccion-sliders.html` (Lección 16, con constructor de sliders). Construir sliders propios con CSS moderno + poco JS. Bootstrap pone el layout (`d-flex`, `gap-*`, `overflow-x-auto`) y los botones.

### Carrusel de Bootstrap o slider propio
| Usa el Carousel (`.carousel`) | Haz el tuyo |
|---|---|
| Pase de fotos normal, rápido y ya accesible | Marquesina, antes/después, pila, movido por scroll |
| Flechas, puntos, autoplay, `ends`, `--bs-carousel-items` | Diseño muy concreto o fila de tarjetas sin JS |

### Slider solo con CSS (scroll-snap)
```html
<div class="snap-pista d-flex gap-5 overflow-x-auto" tabindex="0" role="region" aria-label="Fotos">
  <img src="…" width="1200" height="800" alt="…"> …
</div>
```
```css
.snap-pista { scroll-snap-type: x mandatory; scroll-padding-inline: 1rem; overscroll-behavior-x: contain; }
.snap-pista > * { flex: 0 0 min(80%, 22rem); scroll-snap-align: start; }
```
- El padre lleva **type** y los hijos **align**. `proximity` = imán suave; `center` = centrado.
- Barra de scroll: mejor fina (`scrollbar-width: thin`). Ocúltala solo si hay flechas o puntos.

### Flechas, puntos y arrastre (JS mínimo)
- Flechas: `pista.scrollBy({ left: paso })`. Puntos: `pista.scrollTo({ left })`. El suavizado lo da `scroll-behavior: smooth`.
- Extremos: `IntersectionObserver({ root: pista })` sobre la primera y la última → `disabled`.
- Arrastre: Pointer Events **solo si `pointerType === 'mouse'`** (el táctil ya funciona); mientras arrastras, quita el imán (`scroll-snap-type: none`).

### Tipos especiales
| Tipo | Clave |
|---|---|
| Antes/después | `<input type="range">` invisible encima + `clip-path: inset(0 calc(100% - var(--pos)) 0 0)` |
| Marquesina | logos ×2 (copia `aria-hidden="true"`) + `@keyframes { to { transform: translateX(-50%) } }` + botón de pausa |
| Pantalla completa | diapositivas apiladas, clases `.activa`/`.sale`, `opacity` o `translateX`, `inert` en las ocultas |
| Ken Burns | `@keyframes { to { scale: 1.12 } }` sobre la foto activa |
| Tarjetas 1·2·4 | `flex: 0 0 calc((100% - (n - 1) * hueco) / n)` + `@container` |
| Vertical | `flex-column overflow-y-auto` + `scroll-snap-type: y` + `scroll-snap-stop: always` |
| Movido por scroll | `scroll-timeline` + `animation-timeline` + `sticky`, dentro de `@supports` |

⚠️ `overflow: hidden` en un antepasado rompe `sticky` y `scroll()`: usa `overflow: clip`.

### Autoplay accesible
1. Botón ⏸/▶ visible. 2. Pausa con el ratón encima o el foco dentro. 3. No arranca con `prefers-reduced-motion: reduce`. 4. `aria-live="polite"` solo cuando cambia la persona. 5. Entre 5 y 7 s por diapositiva.

### Accesibilidad y rendimiento
```html
<div role="region" aria-roledescription="carrusel" aria-label="Opiniones">
  <figure role="group" aria-roledescription="diapositiva" aria-label="1 de 4">…</figure>
</div>
```
- Pista con `tabindex="0"` y foco visible. `loading="lazy"` en todas menos la primera; `width`/`height` siempre.
- Anima solo `transform` y `opacity`; scroll nativo antes que JS.

---

## Módulo 19 — Efectos 3D con movimiento 🧊

> 👉 Lección práctica: `leccion-3d.html` (Lección 17, con visor 3D y laboratorio). CSS 3D + JS ligero, sin librerías. Si necesitas modelos 3D reales (mallas, luces, física), usa Three.js.

### Las piezas del espacio 3D
| Pieza | Para qué | Ojo con… |
|---|---|---|
| `perspective: 800px` (padre directo) | Una cámara para todos los hijos | Menor = más exagerado (600–1200px) |
| `transform: perspective(800px) …` | Cámara propia de un elemento | Siempre la primera función |
| `perspective-origin` | Dónde está el ojo | Mismo elemento que `perspective` |
| `transform-style: preserve-3d` | Los hijos viven en 3D | No se hereda; lo rompen `overflow`, `opacity<1`, `filter`, `clip-path`, `mask` |
| `backface-visibility: hidden` | Ocultar la espalda | Base de volteos y anillos |
| `transform-origin` | La bisagra | Puertas, libros, paredes |

Ejes: +X derecha, **+Y abajo**, +Z hacia ti. El orden importa: `rotateY(60deg) translateZ(90px)` orbita; `translateZ(90px) rotateY(60deg)` gira sobre sí mismo.

### Tilt con luz (JS mide, CSS dibuja)
```css
.tilt-zona { perspective: 900px; touch-action: pan-y; }
.tilt { transform: rotateX(var(--rx)) rotateY(var(--ry)); transition: transform .6s; }
.tilt-luz { background: radial-gradient(circle at var(--mx) var(--my), #fff8, transparent 55%); pointer-events: none; }
```
`pointermove` → mide la **zona** (no la tarjeta que gira) → `requestAnimationFrame` → `setProperty('--rx', …)`.

### Recetas de construcción
- **Capas:** `translateZ` distinto por hijo + `preserve-3d` en cada nivel (card y card-body).
- **Volteo:** caras en `grid-area: 1/1`, reverso pre-girado **en el mismo eje** del volteo, botón + `inert` en la cara oculta.
- **Cubo:** cada cara `rotateY(90deg) translateZ(lado/2)`; el cubo gira con `--cx/--cy` (botones, flechas, arrastre con `touch-action: none`).
- **Anillo:** `--radio: calc(ancho / 2 / tan(180deg / n))`; foto i: `rotateY(i × 360deg/n) translateZ(radio)`; anillo: `translateZ(-radio) rotateY(var(--giro))`.
- **Cover flow:** `perspective()` en cada foto + `z-index` (sin preserve-3d, para que no se atraviesen).
- **Isométrica:** sin perspectiva; `rotateX(55deg) rotateZ(-45deg)` y paredes con `transform-origin`.

### Paralaje
- Ratón: capas con `--d`; `translate: calc(var(--px) * var(--d) * -1px) …`; inercia con rAF.
- Scroll sin JS:
```css
@supports (animation-timeline: view()) {
  @media (prefers-reduced-motion: no-preference) {
    .se-levanta { animation: levantarse linear both; animation-timeline: view(); animation-range: entry; }
  }
}
```

### Giroscopio (extra)
`deviceorientation` (`beta`, `gamma`), calibrar con el primer valor; en iOS `DeviceOrientationEvent.requestPermission()` dentro de un clic; solo https.

### Rendimiento
- Anima solo `transform` y `opacity` (solo composición).
- `will-change` con mesura; pocas capas.
- Sombras grandes: anima la `opacity` de un `::after`.
- Mide con DevTools: Rendering → Paint flashing / Layer borders; Performance con CPU 4×.

### Accesibilidad
- `prefers-reduced-motion`: quitar tilt, paralaje y giros automáticos; volteos y botones al instante; el contenido nunca se pierde.
- Nada importante escondido tras `:hover`; teclado, `aria-live` y botón de pausa (WCAG 2.2.2).
- La lección trae un interruptor solo para estudiar; en una web real se respeta siempre la preferencia.

---

## Módulo 20 — Cambiar y combinar colores 🎨

> 👉 Lección práctica: `leccion-combinar-colores.html` (Lección 10, con probador oklch, círculo cromático y generador de paleta).

### El camino del color
**tono** `oklch()` → **escala** `--bs-blue-025…975` → **roles** `--bs-primary-bg/-fg/-contrast…` → **clase** `.theme-primary` (copia los roles en `--bs-theme-*`) → **componente**.

Los 9 roles: `base`, `bg`, `contrast`, `fg`, `fg-emphasis`, `bg-subtle`, `bg-muted`, `border`, `focus-ring`.

### ¿Qué nivel toco?
| Quiero cambiar… | Cómo |
|---|---|
| Un elemento | `style="--bs-theme-bg: …; --bs-theme-contrast: …"` |
| Una zona | `.zona { --bs-primary-* }` (+ `--bs-link-color`) |
| Toda la web | `:root { --bs-primary-* }` sin `@layer`, después de Bootstrap |
| Un tono entero | Los 13 pasos `--bs-blue-*`, o Sass `$blue` |
| Un tema nuevo | `.theme-marca { --bs-theme-* }` en `@layer helpers` |

### Errores típicos
- Cambiar solo `-bg`: piensa en parejas (`bg` ↔ `contrast`, `bg-subtle` ↔ `fg`).
- `.zona { --bs-blue-500: … }` no cambia los botones: `--bs-primary-bg` ya se calculó en `:root`.
- Cambiar solo el paso 500 no recalcula el resto de la escala.
- Un `:root` dentro de `@layer` pierde contra los tokens de Bootstrap.

### oklch y color-mix
`oklch(L C H)`: L = luz percibida, C = intensidad, H = tono.
```css
color-mix(in oklch, var(--c) 20%, white)            /* tinte */
color-mix(in oklch, var(--c) 25%, transparent)      /* transparencia */
color-mix(in oklch, var(--c) 8%, var(--bs-bg-body)) /* hover válido en oscuro */
oklch(from var(--c) calc(l - .1) c h)               /* más oscuro */
```

### Armonías (giros sobre H)
| Armonía | Giros | Cuándo |
|---|---|---|
| Monocromática | 0 | Apps serias, paneles |
| Análoga | ±30° | Natural, tranquila |
| Complementaria | +180° | Que destaque UNA cosa |
| Compl. dividida | +150°, +210° | Contraste sin tensión |
| Tríada | +120°, +240° | Lúdico (uno manda) |
| Tétrada | +90°, +180°, +270° | Muchas categorías |

### Reparto, contraste y modo oscuro
- **60-30-10**: neutros · marca · acento. No pises los colores semánticos.
- **WCAG AA**: 4,5:1 texto normal · 3:1 texto grande, iconos y bordes.
- ⚠️ Blanco sobre `btn-solid theme-primary` ≈ 3,6:1; con `--bs-blue-700` ≈ 8,3:1.
- Nunca informes solo con color. En oscuro: sin negro puro y lo elevado, más claro.

---

## Módulo 21 — Degradados y degradados en movimiento 🌈

> 👉 Lección práctica: `leccion-degradados.html` (Lección 11, con comparador de espacios de color y generador).

Un degradado es una **imagen que dibuja el navegador**: no pesa y, con `var(--bs-*)`, sigue al tema.

### Lo que trae Bootstrap 6
`--bs-gradient` / `.bg-gradient`, `btn-styled`, `progress-bar-striped` y `placeholder-wave`. No hay utilidades de ángulo ni radiales/cónicos.

### Sintaxis
```css
linear-gradient(135deg in oklch, A, B 40%, C)   /* 0deg = arriba */
radial-gradient(circle at 30% 30%, A, transparent 60%)
conic-gradient(from 45deg, A 0 40%, B 0 75%, C 0)
```
Parada dura: `A 50%, B 0`. `repeating-*` crea patrones. En sRGB los opuestos pasan por gris: usa `in oklab` u `in oklch`.

### Acabados
- Mesh: varios `radial-gradient` apilados (la primera capa queda arriba).
- Texto: `background-clip: text` dentro de `@supports`, con color de respaldo.
- Bordes redondeados: doble fondo `padding-box` / `border-box` (no `border-image`).
- Botones: tonos 700 sobre `btn-solid` y repetir `:disabled { background-image: none }`.

### Movimiento
| Técnica | Coste | Uso |
|---|---|---|
| `background-position` | Repinta | Áreas pequeñas, texto |
| `@property` | Repinta | Bordes giratorios, color |
| `transform` de un pseudo-elemento | Solo compone | Auroras, brillos, skeleton |

```css
@property --giro { syntax: '<angle>'; inherits: false; initial-value: 0deg; }
@media (prefers-reduced-motion: no-preference) { .borde { animation: girar 5s linear infinite; } }
@keyframes girar { to { --giro: 360deg; } }
```

### Accesibilidad
Respeta `prefers-reduced-motion`, ofrece pausa si dura más de 5 s, nunca más de 3 destellos por segundo y mide el contraste en el punto más claro.

---

## Módulo 22 — Iconos y redes sociales ✨

> 👉 Lección práctica: `leccion-iconos-redes.html` (Lección 18, con generador de botones sociales).

Bootstrap 6 no incluye iconos: se usa **Bootstrap Icons**, un proyecto aparte.

| Opción | A favor | En contra |
|---|---|---|
| Fuente | Muy fácil de escribir | Descarga todo el juego |
| SVG en línea | Solo lo que usas | HTML más largo |
| Sprite | Dibujas una vez y repites | El archivo externo debe ser del mismo dominio |

```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
<i class="bi bi-heart fs-2xl fg-danger" aria-hidden="true"></i>
```
- Tamaño con `fs-*`; el color se hereda (`currentColor`).
- Botón de solo icono: `btn-icon` + `aria-label`; zona táctil recomendada de 44 px.
- Colores de marca: `--bs-theme-bg` + `--bs-theme-contrast` sobre `btn-solid`. Blanco sobre WhatsApp o Telegram no pasa contraste.

### Compartir sin scripts de terceros
| Red | URL |
|---|---|
| WhatsApp | `https://wa.me/?text=…` |
| Facebook | `https://www.facebook.com/sharer/sharer.php?u=…` |
| X | `https://x.com/intent/tweet?url=…&text=…` |
| LinkedIn | `https://www.linkedin.com/sharing/share-offsite/?url=…` |
| Telegram | `https://t.me/share/url?url=…&text=…` |
| Correo | `mailto:?subject=…&body=…` |

Codifica con `encodeURIComponent()`, usa `rel="noopener noreferrer"` y `navigator.share()` con plan B de copiar enlace.

### Vista previa al compartir
```html
<meta property="og:title" content="Título">
<meta property="og:image" content="https://example.com/portada.jpg">
<meta name="twitter:card" content="summary_large_image">
```
La imagen debe ser una URL absoluta y pública (habitual: 1200 × 630).

---

## Módulo 23 — Menús de todo tipo 🧭

> 👉 Lección práctica: `leccion-menus.html` (Lección 19, con constructor de navbar).

| Situación | Patrón |
|---|---|
| 3–7 secciones | Navbar |
| Muchas categorías | Mega menú |
| Móvil o filtros | Drawer |
| Panel de administración | Sidebar |
| App móvil (3–5 destinos) | Barra inferior |
| Vistas del mismo contenido | Pestañas |
| Usuarios expertos | Command palette, menú contextual |

```html
<nav class="navbar md:navbar-expand bg-1" aria-label="Principal">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">Marca</a>
    <dialog class="drawer drawer-end" id="menu" aria-label="Menú">…</dialog>
    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
            data-bs-target="#menu" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>
```
- Oscura: `data-bs-theme="dark"` (no existe `navbar-dark`).
- Menú rico: `menu-item-icon`, `menu-item-content`, `submenu`.
- Drawer: `drawer-start|end|top|bottom|fullscreen`; `lg:drawer` es panel en móvil y columna en escritorio.
- Barra inferior: `fixed-bottom md:d-none` + `env(safe-area-inset-bottom)`.
- "Más…": `data-bs-toggle="nav-overflow"`.
- ScrollSpy no pone `aria-current`: añádelo en `activate.bs.scrollspy`.

### Accesibilidad
- `<nav aria-label>` y `aria-current="page"`.
- Enlace navega, botón actúa; Escape cierra y devuelve el foco.
- Skip link con `visually-hidden-focusable`.
- No pongas `role="menu"` a una navegación.

---

## Módulo 24 — Footers profesionales 🦶

> 👉 Lección práctica: `leccion-footer.html` (Lección 20, con constructor de footers).

El pie es el "mostrador de información": rescata a quien no encontró algo y ofrece el siguiente paso. Imprescindible: quién eres, contacto, enlaces legales y ©.

### Semántica
- `<footer>` fuera de `<main>`.
- `<nav aria-label="…">` por grupo de enlaces, con listas `<ul>`.
- `<address>` solo para el contacto de la web o del autor.

### Pegado abajo
```html
<body class="d-flex flex-column min-vh-100">
  <main class="flex-grow-1">…</main>
  <footer>…</footer>
</body>
```

### Tipos
| Tipo | Cuándo |
|---|---|
| Mínimo | Paneles, checkout |
| Centrado | Portfolio |
| Columnas (`row-cols-2 md:row-cols-4`) | Webs con secciones |
| Newsletter | Contenido recurrente |
| Fat footer | Grandes organizaciones |
| CTA previo | Landings, SaaS |
| Mapa y horario | Negocio local |
| Plegable (`<details>`) | Muchos enlaces en móvil |
| Reveal (`sticky; bottom:0`) | Campañas |

### Detalles clave
- Oscuro: `data-bs-theme="dark"` + `bg-body fg-body`.
- Newsletter: `data-bs-validate novalidate`; el servidor valida siempre.
- Año automático con `new Date().getFullYear()`.
- Volver arriba: ancla que funciona sin JS; respeta `prefers-reduced-motion`.
- Contraste ≥ 4,5:1 e iconos de redes con `aria-label`.

---

## Módulo 25 — Formularios profesionales 📝

> 👉 Lección práctica: `leccion-formularios-pro.html` (Lección 21, con constructor de formularios). Los controles sueltos están en `leccion-formularios.html`.

- Pide lo mínimo, en una columna y con etiqueta visible.
- «Premia pronto, castiga tarde»: valida al salir del campo y al enviar.
- El servidor valida siempre.

```js
form.noValidate = true
const v = campo.validity            // valueMissing, typeMismatch, tooShort…
campo.classList.toggle('is-invalid', !v.valid)
campo.setAttribute('aria-invalid', String(!v.valid))
```

| Formulario | Claves |
|---|---|
| Login | `username`, `current-password`, error genérico |
| Registro | `new-password`, `Strength` |
| Recuperar | Respuesta neutra, `data-bs-otp` |
| Pago | `cc-number`, `cc-exp`, `inputmode="numeric"` |
| Reserva | `Datepicker` con `dateMin` |
| Wizard | `stepper` y un `fieldset` por paso |

⚠️ En una web real los datos de tarjeta van en la pasarela de pago, nunca en tus inputs.

- Anti-spam: honeypot (no sustituye al servidor).
- Accesibilidad: foco al primer error y `aria-describedby`.
- RGPD: casilla sin marcar, una por finalidad.

---

## Módulo 26 — Tarjetas de todo tipo 🃏

> 👉 Lección práctica: `leccion-tarjetas.html` (Lección 22, con constructor de tarjetas).

Una tarjeta es una unidad de contenido autónoma. Para comparar datos columna a columna, mejor una tabla.

```html
<article class="card">
  <img src="foto.jpg" class="card-img-top ratio-16x9 object-fit-cover" alt="">
  <div class="card-body">
    <h3 class="fs-lg fw-bold">Título</h3>
    <p class="card-subtitle fg-3">Subtítulo</p>
    <p>Texto.</p>
  </div>
  <div class="card-footer">Pie</div>
</article>
```
En v6 no existen `card-title` ni `card-text`, y no hay sombra por defecto.

| Diseño | Clases |
|---|---|
| Imagen arriba / abajo | `card-img-top` / `card-img-bottom` |
| Horizontal | `card-row` + `card-img-start` / `card-img-end` |
| De fondo | `card-img` + `card-img-overlay` |

### Rejillas
- Alturas iguales: `row row-cols-*` + `h-100` + `mt-auto`.
- Columnas automáticas: `repeat(auto-fill, minmax(min(100%, 14rem), 1fr))`.
- Masonry: `columns` + `break-inside: avoid`.

### Clicable y efectos
- `stretched-link` en el enlace del título; otros botones con `position-relative z-2`.
- Hover: añade `:focus-within` y respeta `prefers-reduced-motion`.
- Skeleton: `placeholder-wave` + `aria-busy`. Expandible: `<details>`.

---

## Módulo 27 — Tablas de todo tipo 📊

> 👉 Lección práctica: `leccion-tablas.html` (Lección 23, con constructor de tablas).

Usa `<table>` si el dato se lee cruzando fila y columna; para maquetar, grid o flexbox.

```html
<table class="table caption-top">
  <caption>Ventas</caption>
  <thead><tr><th scope="col">Tienda</th><th scope="col" class="text-end">Total</th></tr></thead>
  <tbody><tr><th scope="row">Centro</th><td class="text-end">93</td></tr></tbody>
</table>
```

| Necesito | Uso |
|---|---|
| Variantes | `table-striped`, `table-hover`, `table-bordered`, `table-sm` |
| Color | `theme-*` en tabla, fila o celda |
| Scroll | `table-responsive` en un `div` |
| Cabecera fija | caja con `max-height` + `sticky-top` en `thead` |
| Columna fija | `position-sticky start-0 z-1` |
| Tarjetas en móvil | `sm:table-stacked` + `data-cell` |

- Ordenar: botón dentro del `th` y `aria-sort` en la columna activa.
- "Marcar todo": `indeterminate` para selección parcial.
- Formato con `Intl`; CSV con `;` y BOM.
- Contempla cargando, vacío, sin resultados y error.

---

## Módulo 28 — Galerías de imágenes 🖼️

> 👉 Lección práctica: `leccion-galerias.html` (Lección 24, con lightbox y constructor de galerías).

- `img-fluid` encoge pero no agranda; para llenar la caja, `w-100 h-auto`.
- `ratio-*` va en la propia imagen, con `object-fit-cover` (recorta) o `object-fit-contain`.
- `alt` describe; decorativa: `alt=""`.

| Tipo | Cómo |
|---|---|
| Uniforme | `row row-cols-2 md:row-cols-3 g-3` |
| auto-fill | `repeat(auto-fill, minmax(min(100%, 11rem), 1fr))` |
| Masonry | `columns` + `break-inside: avoid` |
| Bento | `grid-template-areas` o `span` |
| Justificada | `flex: var(--r) 1 calc(var(--r) * 9rem)` |

- Lightbox: `<dialog class="dialog">` + flechas, swipe y contador.
- Filtros: `hidden` + `startViewTransition` con respaldo.
- Hover accesible: `:focus-visible` y `prefers-reduced-motion`.

```html
<img src="foto-800.jpg" srcset="foto-400.jpg 400w, foto-800.jpg 800w"
     sizes="(width >= 1024px) 40vw, 100vw"
     width="800" height="533" loading="lazy" decoding="async" alt="…">
```
La imagen principal lleva `fetchpriority="high"` y nunca `lazy`.

---

## Módulo 29 — Botones de todo tipo 🔘

> 👉 Lección práctica: `leccion-botones.html` (Lección 25, con constructor de botones).

- Si **lleva** a un sitio, `<a href>`; si **hace** algo, `<button>`.
- Escribe siempre `type`: dentro de un formulario el valor por defecto es `submit`.

```html
<button type="button" class="btn-solid theme-inverse btn-lg rounded-pill">Pedir mi kit</button>
```
```css
.boton-marca { --bs-btn-bg: oklch(48% .19 300); --bs-btn-hover-bg: oklch(42% .19 300); }
```

| Necesidad | Solución |
|---|---|
| Solo icono | `btn-icon` + `aria-label` |
| Ancho en móvil | `d-grid sm:d-flex` o `w-100` |
| Toggle | `data-bs-toggle="button"` |
| Elegir un valor | `label.btn-check` con radio o checkbox |
| Cargando | `spinner-border spinner-sm` + `aria-disabled="true"` |
| Dividido | `menu-toggle-split` + `data-bs-toggle="menu"` |

- Un solo botón primario por bloque, con verbo.
- Para borrar, mejor "Deshacer" que "¿Seguro?".
- Blanco sobre `theme-primary` da 3,56:1: usa `theme-inverse` o `--bs-blue-700`.
- Área táctil recomendada: 44 px. No quites el anillo de `:focus-visible`.

---

## Módulo 30 — Ventanas modales 🪟

> 👉 Lección práctica: `leccion-modales.html` (Lección 26, con constructor de modales).

En Bootstrap 6 el modal es `Dialog` sobre `<dialog>` nativo. Úsalo solo si hay que resolver algo **ahora**; para avisar, un toast.

```html
<button data-bs-toggle="dialog" data-bs-target="#m">Abrir</button>
<dialog class="dialog" id="m" aria-labelledby="mT">
  <div class="dialog-header"><h2 class="dialog-title" id="mT">Título</h2></div>
  <div class="dialog-body">…</div>
  <div class="dialog-footer"><button data-bs-dismiss="dialog">Cerrar</button></div>
</dialog>
```

| Quiero | Uso |
|---|---|
| Tamaño | `dialog-sm`, `-lg`, `-xl`, `-fullscreen` |
| Scroll interno | `dialog-scrollable` |
| No cerrar fuera / con Esc | `data-bs-backdrop="static"`, `data-bs-keyboard="false"` |
| No modal | `data-bs-modal="false"` |
| Bottom sheet | `drawer drawer-bottom drawer-sheet` |

- Eventos: `show`, `shown`, `hide`, `hidden` (+ `.bs.dialog`).
- `<form method="dialog">` cierra sin enviar nada.
- Cookies: rechazar y aceptar con el mismo peso.
- Siempre `aria-labelledby`; el foco vuelve al botón que abrió.

---

## Módulo 31 — Acordeones y desplegables 🪗

> 👉 Lección práctica: `leccion-acordeones.html` (Lección 27, con constructor de acordeones).

| Necesidad | Usa |
|---|---|
| Lista de secciones (FAQ, ajustes) | Acordeón `<details>` |
| Un bloque con botón libre | Collapse |
| Vistas alternativas | Pestañas |

```html
<div class="accordion">
  <details class="accordion-item" name="faq" open>
    <summary class="accordion-header">Pregunta</summary>
    <div class="accordion-body">Respuesta</div>
  </details>
</div>
```
- Mismo `name` = solo uno abierto. Variantes: `accordion-flush`, `accordion-gap`, `accordion-sm`, `theme-*`.
- Animación con `::details-content` + `interpolate-size`.
- Evento nativo `toggle` (no hay `*.bs.accordion`).
- Collapse: `data-bs-toggle="collapse"` + `data-bs-target`.
- Nada interactivo dentro de `summary`; respeta `prefers-reduced-motion`.

---

## Módulo 32 — Pestañas 🗂️

> 👉 Lección práctica: `leccion-pestanas.html` (Lección 28, con constructor de pestañas).

Un panel cada vez en el mismo hueco. Si cambias de página, es navegación.

```html
<div class="nav nav-tabs" role="tablist" aria-label="Ficha">
  <button class="nav-link active" id="t1" data-bs-toggle="tab" data-bs-target="#p1" type="button" role="tab" aria-controls="p1" aria-selected="true">Info</button>
</div>
<div class="tab-content">
  <div class="tab-pane show active" id="p1" role="tabpanel" aria-labelledby="t1" tabindex="0">…</div>
</div>
```

| Para | Usa |
|---|---|
| Estilos | `nav-tabs`, `nav-pills`, `nav-underline`, `card-header-tabs` |
| Vertical | `flex-column` + `aria-orientation="vertical"` |
| Abrir desde la URL | `data-bs-hash` en el panel |
| Móvil | scroll, `NavOverflow`, `<select>` o acordeón |

`Tab.getOrCreateInstance(boton).show()`; eventos `hide`, `show`, `hidden`, `shown` (+ `.bs.tab`). Lo imprescindible va fuera de las pestañas.

---

## Módulo 33 — Crear una web completa 🏗️

> 👉 Lección práctica: `leccion-crear-pagina.html` (Lección 47). Web terminada: `proyectos/web-base/index.html`.

1. **Planificar**: quién la visita y qué quieres que haga.
2. **Boceto**, primero en móvil.
3. **Carpeta**: `index.html`, `css/estilos.css`, `js/main.js`.
4. **Construir** sección a sección con textos reales.
5. **Revisar**, posicionar, optimizar y publicar.

| Sección | Clave |
|---|---|
| Menú | `navbar lg:navbar-expand` + `dialog.drawer` |
| Hero | `row align-items-center` + `lg:col-6`, un solo `h1` |
| Servicios | `md:col-4` + `card h-100` |
| Galería | `ratio-4x3 object-fit-cover` + `loading="lazy"` |
| Preguntas | `details.accordion-item` con el mismo `name` |
| Contacto | `form-field` + `data-bs-validate novalidate` |

Una web estática no envía correos sola. Prueba a 360, 768, 1024 y 1440 px y con teclado antes de publicar.

---

## Módulo 34 — Convertir a WordPress 🔵

> 👉 Lección práctica: `leccion-wordpress.html` (Lección 48). Tema: `proyectos/wordpress-tema/mi-tema-bootstrap/`.

| HTML | Tema |
|---|---|
| Cabecera | `header.php` (con `wp_head()`) |
| Secciones | `front-page.php` + `template-parts/` |
| Pie | `footer.php` (con `wp_footer()`) |

```php
wp_enqueue_style( 'mtb-bootstrap', MTB_BS_CSS, array(), null );
wp_enqueue_script_module( 'mtb-bootstrap', MTB_BS_JS, array(), null ); // type="module", WP 6.5+
```
- Loop: `while ( have_posts() ) { the_post(); … }`
- Menús con `wp_nav_menu()` y filtros para `nav-item` / `nav-link`.
- Escapa al mostrar: `esc_html()`, `esc_attr()`, `esc_url()`.
- El zip debe contener la carpeta del tema con `style.css` dentro.
- El formulario es de demostración: usa un plugin para enviar.

---

## Módulo 35 — Convertir a Joomla 🟠

> 👉 Lección práctica: `leccion-joomla.html` (Lección 49). Plantilla: `proyectos/joomla-plantilla/`.

| Concepto | Qué es |
|---|---|
| Posición | Hueco con nombre en la plantilla |
| Módulo | Caja de contenido que se coloca en una posición |
| Componente | Contenido principal de la página |
| Override | Tu copia de un diseño, en `html/` |

- `templateDetails.xml`: nombre, archivos, posiciones, idiomas y opciones.
- `joomla.asset.json`: CSS y JS; el bundle de Bootstrap 6 va con `"type": "module"`.

```php
defined('_JEXEC') or die;
$this->getWebAssetManager()->usePreset('template.mitemabootstrap');
```
Joomla trae su propio Bootstrap 5: no pidas recursos `bootstrap.*`. El zip contiene el **contenido** de la carpeta. Escapa con `htmlspecialchars()` o `$this->escape()`.

---

## Módulo 36 — Alertas y avisos 🔔

> 👉 Lección práctica: `leccion-alertas.html` (Lección 29, con constructor de alertas).

| Tipo | Para | ¿Se va solo? |
|---|---|---|
| Mensaje en línea | Un campo | Al corregir |
| Alerta | Esta página | No |
| Toast | Confirmar una acción | Sí, si no es crítico |
| Banner | Todo el sitio | Cuando deje de aplicar |
| Modal | Decidir antes de seguir | No |

```html
<div class="alert theme-success">
  <p>Guardado.</p>
  <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Cerrar"></button>
</div>
```
- API `close()`; eventos `close.bs.alert` y `closed.bs.alert`.
- Texto desde JS con `textContent`.
- Toasts: `toast-container position-fixed p-3 bottom-0 end-0`.
- `role="status"` por defecto; `role="alert"` solo si es urgente. Icono y palabra además del color.

---

## Módulo 37 — Barras de progreso ⏳

> 👉 Lección práctica: `leccion-progreso.html` (Lección 30, con constructor de barras).

| Situación | Indicador |
|---|---|
| Se puede medir | Barra determinada |
| No se sabe cuánto falta | Spinner o barra de barrido |
| Carga de contenido | Skeleton (`placeholder`) |
| Etapas con nombre | `stepper` |
| Medida en un rango | `<meter>` |

```html
<div class="progress" role="progressbar" aria-label="Subida"
     aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar theme-success" style="width: 40%"></div>
</div>
```
- Altura `--bs-progress-height`; rayas `progress-bar-striped` y `progress-bar-animated`.
- Stepper: `ol.stepper` > `li.stepper-item.active` + `aria-current="step"`.
- Circulares: `conic-gradient` o SVG (Bootstrap no los trae).
- Contraseña: componente `Strength`.
- Accesibilidad: nombre en cada barra, `aria-busy` y `prefers-reduced-motion`.

---

## Módulo 38 — Migas de pan 🍞

> 👉 Lección práctica: `leccion-breadcrumbs.html` (Lección 31, con constructor de migas).

Úsalas con 3 niveles o más; no en webs planas ni en procesos por pasos.

```html
<nav aria-label="Ruta de navegación">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a class="breadcrumb-link" href="/">Inicio</a></li>
    <li class="breadcrumb-divider" aria-hidden="true"></li>
    <li class="breadcrumb-item"><span class="breadcrumb-link active" aria-current="page">Café</span></li>
  </ol>
</nav>
```
- Separador vacío = chevrón; con texto o icono, muestra eso.
- Móvil: deslizar, truncar, plegar en un menú "…" o solo "Volver".
- SEO: JSON-LD `BreadcrumbList`.
- WordPress: función propia o plugin. Joomla: `mod_breadcrumbs`.

---

## Módulo 39 — Paginación 🔢

> 👉 Lección práctica: `leccion-paginacion.html` (Lección 32, con constructor de paginación).

Bootstrap solo pinta los botones: no hay plugin JS.

```html
<nav aria-label="Páginas de resultados">
  <ul class="pagination flex-wrap">
    <li class="page-item disabled"><span class="page-link">Anterior</span></li>
    <li class="page-item active"><a class="page-link" href="?page=1" aria-current="page">1</a></li>
    <li class="page-item"><a class="page-link" href="?page=2">2</a></li>
  </ul>
</nav>
```
- Tamaño `pagination-sm|lg`; alinear con `justify-content-*`.
- Datos: `datos.slice((p-1)*n, p*n)`.
- URL: validar `?page=`, `history.pushState` y `popstate`.
- WordPress `paginate_links()`; Joomla, override de `layouts/joomla/pagination/`.
- Contraste del activo: `--bs-pagination-active-bg: var(--bs-blue-700)`.

---

## Módulo 40 — Tooltips 💬

> 👉 Lección práctica: `leccion-tooltips.html` (Lección 33, con laboratorio constructor de tooltips)

Etiqueta breve y no interactiva. **Regla de oro:** si hace falta leerla para completar la tarea, el texto va visible.

```js
Tooltip.getOrCreateInstance('#especial', { delay: { show: 400, hide: 0 } }) // primero las especiales
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => Tooltip.getOrCreateInstance(el))
```

| Necesidad | Solución |
|---|---|
| Posición | `data-bs-placement="top md:right"` (también `-start`/`-end`) |
| Disparador | `data-bs-trigger`: `hover focus` (defecto), `click`, `manual` |
| Retraso / separación | `data-bs-delay='{"show":300,"hide":0}'`, `data-bs-offset="0,12"` |
| HTML | `data-bs-html="true"` (saneado; `kbd`, `style` y formularios se eliminan) |
| Estilo | `data-bs-custom-class` + variables `--bs-tooltip-*` |
| Botón `disabled` | tooltip en un `span.d-inline-block` con `tabindex="0"` |
| Elementos dinámicos | instancia en el contenedor con `selector` |
| Cambiar texto | `setContent({ '.tooltip-inner': '¡Copiado!' })` |
| Borrar el elemento | `dispose()` antes, o queda un globo fantasma |

- **Eventos:** `show`, `inserted`, `shown`, `hide`, `hidden` (`.bs.tooltip`), en el disparador.
- **Accesibilidad:** `aria-label` en botones de icono; Escape lo cierra; revisar WCAG 1.4.13.
- **Táctil:** no hay hover; nada imprescindible en un tooltip.

---

## Módulo 41 — Popovers 🗨️

> 👉 Lección práctica: `leccion-popovers.html` (Lección 34, popovers: fichas, confirmaciones, recorridos guiados y API nativa)

Un popover es un "post-it" que sale junto a un botón, sin bloquear la página.

| Si necesitas… | Usa |
|---|---|
| Nombrar algo en pocas palabras | Tooltip |
| Explicar, mostrar una ficha o una miniacción | Popover |
| Una lista de acciones | Menú |
| Una decisión seria o un formulario largo | Modal (dialog) |

```js
document.querySelectorAll('[data-bs-toggle="popover"]')
  .forEach(el => Popover.getOrCreateInstance(el))
```

- Atributos: `data-bs-title`, `data-bs-content`, `data-bs-placement` (defecto `right`; admite `"bottom lg:right"`), `data-bs-trigger` (defecto `click`), `data-bs-html`, `data-bs-container`, `data-bs-custom-class`.
- Cerrar al pulsar fuera: `trigger="focus"` sobre `<a tabindex="0" role="button">`, o un oyente `pointerdown` que llame a `hide()`.
- Saneado: las cadenas HTML se filtran con `allowList` (fuera `button`, `input`, `table`, `style`, `data-*`). Los **elementos del DOM no se filtran**.
- Con controles dentro: `<template>` clonado, `role="dialog"`, gestionar el foco y `dispose()` antes de quitar el botón.
- Métodos: `show`, `hide`, `toggle`, `update`, `setContent`, `enable`, `disable`, `dispose`.
- Eventos: `show`, `inserted`, `shown`, `hide`, `hidden` (`.bs.popover`). `setContent()` vuelve a disparar `shown`.
- Estilo: variables `--bs-popover-*` desde tu `customClass`.
- Nativo: `<div popover>` + `popovertarget`, sin JS y con cierre al pulsar fuera, pero sin flecha ni colocación automática.

---

## Módulo 42 — Spinners ⏳

> 👉 Lección práctica: `leccion-spinners.html` (Lección 35, spinners, botones ocupados, velos y esqueletos)

Un spinner dice "estoy en ello" cuando no sabes cuánto falta. Si lo sabes, usa una barra de progreso; si conoces la forma del contenido, un esqueleto.

```html
<div class="spinner-border" role="status">
  <span class="visually-hidden">Cargando…</span>
</div>
```

| Clase | Para qué |
|---|---|
| `spinner-border` / `spinner-grow` | Anillo / latido |
| `spinner-sm` | Tamaño `.75em` |
| `spinner-rotate` | Gira cualquier elemento (con `d-inline-block`) |
| `fg-*` / `fs-*` | Color / tamaño (`theme-*` solo no colorea) |
| `placeholder` + `placeholder-glow\|wave` | Esqueleto |

### Buenas prácticas
- Botón ocupado: `spinner-sm` dentro, `aria-disabled="true"` y `finally` para restaurarlo.
- Velo: `position-relative` + capa `position-absolute top-0 start-0 w-100 h-100`, e `inert` debajo.
- Diseña cuatro estados: cargando, datos, vacío y error con "Reintentar". `fetch` no falla con 404/500: mira `res.ok`.
- Contra el parpadeo: retardo de unos 300 ms y visible al menos 500 ms.
- Accesibilidad: `role="status"` con texto y `aria-busy` en la zona que carga.
- Velocidad propia (`--bs-spinner-animation-speed`) dentro de `prefers-reduced-motion: no-preference`.

---

## Módulo 43 — Notificaciones toast 🔔

> 👉 Lección práctica: `leccion-toasts.html` (Lección 36, Intermedio)

### Cuándo usarlo
Un toast confirma algo sin interrumpir. Si es grave o hay que actuar, usa una alerta o un modal. Los errores de formulario van junto al campo.

### Marcado y JS
```html
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div class="toast" id="aviso" role="status" aria-atomic="true">
    <div class="toast-body">Guardado</div>
  </div>
</div>
```
```js
Toast.getOrCreateInstance('#aviso', { delay: 6000 }).show()
```

| Qué | Valores |
|---|---|
| Opciones | `autohide` (true), `delay` (5000) |
| Métodos | `show`, `hide`, `isShown`, `dispose` |
| Eventos | `show`, `shown`, `hide`, `hidden` + `.bs.toast` |
| Clases | `theme-*`, `toast-translucent`, `toast-instant` |

### Claves
- El reloj se pausa con ratón o foco y **vuelve a empezar** al salir.
- `hide()` no borra: limpia en `hidden.bs.toast`. Limita a unos 3.
- Texto siempre con `textContent`, nunca `innerHTML` con datos externos.
- Región viva presente desde el principio: `status` para lo normal, `alert` para lo urgente.
- Errores y acciones importantes: sin autocierre o con tiempo de sobra (WCAG 2.2.1).

---

## Módulo 44 — Listas 📋

> 👉 Lección práctica: `leccion-listas.html` (Lección 37, listas HTML y list group)

### Elegir la etiqueta
| Etiqueta | Cuándo |
|---|---|
| `ul` | El orden da igual |
| `ol` | El orden importa (pasos, ranking) |
| `dl` | Parejas término → valor |

### Clases
- `list-unstyled` quita viñetas (solo ese nivel); `list-inline` + `list-inline-item` ponen en línea.
- `list-group` + `list-group-item`; `list-group-item-action` para filas `<a>` o `<button>`.
- `active` (+ `aria-current`), `disabled`, `list-group-flush`, `list-group-numbered`.
- Color con `theme-*`; no hay `list-group-item-success`.
- Las horizontales con prefijo miran el contenedor, no la pantalla:

```html
<div class="contains-inline">
  <ul class="list-group sm:list-group-horizontal">…</ul>
</div>
```

### Con JavaScript
- Contenido asociado: plugin `Tab` (`data-bs-toggle="tab"`, `data-bs-target`, `tab-content` / `tab-pane`).
- Texto del usuario: `<template>` + `textContent`, nunca `innerHTML`.
- Reordenar: botones siempre; arrastrar solo como extra.
- Texto recortado en una fila flex: `flex-grow-1 min-w-0` + `text-truncate`.
- La línea de tiempo no existe en Bootstrap: `ol` + CSS propio.

---

## Módulo 45 — Badges 🏷️

> 👉 Lección práctica: `leccion-badges.html` (Lección 38, Intermedio)

Un badge es un dato muy corto (estado, categoría o cantidad) pegado a otra cosa. Si se pulsa para hacer algo, usa un botón; si se elige o se quita, un `chip`.

| Quiero | Código |
|---|---|
| Sólido / suave / borde | `badge theme-*` · `badge-subtle` · `badge-outline` |
| Más aire / píldora | `badge-lg` · `rounded-pill` |
| En la esquina | padre `position-relative` + `position-absolute top-0 start-100 translate-middle` |
| Chip | `chip`, `chip-icon`, `chip-img`, `chip-dismiss`, `active` + `aria-pressed` |

```html
<button type="button" class="btn-outline theme-secondary position-relative" aria-label="Avisos: 5 sin leer">
  🔔 <span class="badge theme-danger rounded-pill position-absolute top-0 start-100 translate-middle" aria-hidden="true">5</span>
</button>
```

- La letra es `0.75em` (mínimo 12px): crece con la fuente del padre; `badge-lg` solo añade relleno.
- El badge hereda el tema del padre: dentro de algo coloreado, dale su propio `theme-*`.
- `.badge:empty` se oculta: útil para contadores a 0; un punto necesita dentro un texto `visually-hidden`.
- Contador: ocultar a 0, mostrar `99+` y dar la cifra real a los lectores de pantalla.
- Con tema, el fondo lo manda `--bs-theme-bg` (no `--bs-badge-bg`).
- Contraste: sólidos `primary`, `success` y `danger` no llegan a AA (usa tonos 600/700), y varios suaves y con borde fallan en modo claro.
- No informes solo con color: añade texto o icono. Las animaciones, solo con `prefers-reduced-motion: no-preference`.

---

## Módulo 46 — Offcanvas (Drawer) 🗄️

> 👉 Lección práctica: `leccion-offcanvas.html` (Lección 39, Intermedio)

En Bootstrap 6 el *offcanvas* se llama **Drawer** y usa `<dialog>`. Sirve para menús, carritos, filtros y formularios sin salir de la página.

```html
<button type="button" data-bs-toggle="drawer" data-bs-target="#panel">Abrir</button>
<dialog class="drawer drawer-end" id="panel" aria-labelledby="t">
  <div class="drawer-header"><h2 class="drawer-title" id="t">Título</h2>
    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button></div>
  <div class="drawer-body">…</div>
  <div class="drawer-footer">…</div>
</dialog>
```

| Qué | Cómo |
|---|---|
| Posición (obligatoria) | `drawer-start`, `-end`, `-top`, `-bottom`, `-fullscreen` |
| Variantes | `drawer-sheet`, `drawer-fit-content`, `drawer-translucent`, `drawer-instant` |
| Tamaño | `--bs-drawer-width` (400px), `--bs-drawer-height` (30vh) |
| Opciones | `data-bs-backdrop` (`static`/`false`), `data-bs-scroll`, `data-bs-keyboard` |
| No modal | `backdrop="false"` **y** `scroll="true"` |
| Responsive | `lg:drawer drawer-start` + `lg:flex-column` en el cuerpo + botón `lg:d-none` |
| API y eventos | `Drawer.getOrCreateInstance()`, `show/hide/toggle/dispose`; `show, shown, hide, hidden, hidePrevented.bs.drawer` |
| Migración | `offcanvas-*` → `drawer-*`; `offcanvas-lg` → `lg:drawer`; `.show` → `[open]` |

- Un disparador de drawer pulsado con otro abierto lo sustituye; un Dialog se apila encima.
- Para enlaces internos: `await drawer.hide()` y después navegar.

---

## Módulo 47 — Scrollspy 🧭

> 👉 Lección práctica: `leccion-scrollspy.html` (Lección 40, franja de lectura, cabecera fija, índice automático y laboratorio)

Scrollspy solo pone `active` en el enlace de la sección que estás leyendo y lanza un evento. No crea índices ni dibuja nada.

```html
<nav id="indice" class="nav flex-column" aria-label="Índice">
  <a class="nav-link" href="#uno">Uno</a>
</nav>
<div class="overflow-auto" style="height:16rem" tabindex="0"
     data-bs-spy="scroll" data-bs-target="#indice">
  <section id="uno">…</section>
</div>
```

| Opción / API | Detalle |
|---|---|
| `data-bs-top-margin` | Franja superior, `12%` por defecto; admite `96px` (siempre con unidad) |
| `data-bs-root-margin`, `data-bs-threshold` | Ajustes del IntersectionObserver |
| `data-bs-smooth-scroll` | Respeta movimiento reducido, pero ignora `scroll-margin-top` |
| `refresh()` / `dispose()` | Tras cambiar o mostrar contenido / dejar de vigilar |
| `activate.bs.scrollspy` | En el elemento espiado; enlace en `relatedTarget` |

- Gana la última sección que toca la franja; al final del scroll, la última.
- Pon el `id` en la `<section>`, no solo en el título.
- Cabecera fija: alto ≤ `scroll-margin-top` < `topMargin`.
- `body { overflow-x: hidden }` rompe el espiado de la página.
- Un enlace por sección e instancia: un segundo índice se sincroniza con el evento.
- No añade `aria-current`: ponlo tú (`location`).
- Índice automático: `createElement` + `textContent`, nunca `innerHTML`.
- En un drawer, cierra por JS y desplaza en `hidden.bs.drawer`.

---

## Módulo 48 — Combobox 🔽

> 👉 Lección práctica: `leccion-combobox.html` (Lección 41, Combobox)

Nuevo en Bootstrap 6 (alpha.2): un campo o botón más un `.menu` hermano, con búsqueda, chips y envío en formularios. Si basta un `<select>` nativo, úsalo.

### Marcado básico
```html
<div class="combobox" data-bs-toggle="combobox" data-bs-name="idioma">
  <input class="form-control combobox-input" aria-label="Idioma">
</div>
<div class="menu">
  <button class="menu-item" type="button" data-bs-value="es">Español</button>
</div>
```

### Variantes
| Variante | Clases |
|---|---|
| Editable | `.combobox` + `.combobox-input` |
| Múltiple | `.combobox-control` + `.form-ghost` + `data-bs-multiple="true"` |
| Botón | `.combobox-toggle` + `.combobox-value` |

### Opciones y API
- `data-bs-search-normalize="true"` para ignorar acentos; `data-bs-allow-custom`, `data-bs-max-items`, `data-bs-placement`.
- Evento `change.bs.combobox`; métodos `getValues()`, `add()`, `remove()`, `clear()`, `update()`.
- Opciones dinámicas: créalas con `textContent` y llama a `update()`.

### Cuidado con
- `required` no sirve: valida con `getValues().length`.
- `add()` y `clear()` en selección simple mueven el foco.
- Textos fijos en inglés ("2 selected", "Remove …").

---

## Módulo 49 — Datepicker 📅

> 👉 Lección práctica: `leccion-datepicker.html` (Lección 42, con laboratorio constructor, reservas y recetas)

Calendario nuevo de Bootstrap 6 (usa Vanilla Calendar Pro, incluido en el bundle). Para una sola fecha sencilla, mejor `<input type="date">`.

```html
<input type="text" class="form-control" data-bs-toggle="datepicker"
       data-bs-locale="es-ES" data-bs-date-min="today" autocomplete="off">
```

| Necesito | Cómo |
|---|---|
| Siempre visible | `data-bs-inline="true"` en un `div` |
| Rango o varios días | `data-bs-selection-mode="multiple-ranged\|multiple"` |
| Límites | `data-bs-date-min/max` (ISO o `today`) |
| Fecha inicial | `data-bs-selected-dates='["2027-06-05"]'` |
| Bloquear días | `vcpOptions: { disableDates, disableWeekdays }` (solo JS) |

### API
`getSelectedDates()` (ISO), `setSelectedDates()`, `show/hide/toggle`, `dispose`. Evento `change.bs.datepicker` (`event.dates`).

### Trampas
- Con `name`, envía ISO mediante un campo oculto.
- Sin `dateMin`, el mínimo es 1970.
- Al teclear, el formato debe ser exacto (`5/6/2027`, no `05/06/2027`); los rangos no se pueden teclear.
- `setSelectedDates()` no valida, no cambia de mes ni lanza `change`.
- No uses `toISOString()` para obtener la fecha local.

---

## Módulo 50 — El CSS de Bootstrap a fondo 🎨

> 👉 Lección práctica: `leccion-css-bootstrap.html` (Lección 43, con rayos X del CSS en vivo, buscador de variables y generador de `<link>`)

`dist/css/` trae 4 sabores × 3 formatos (`.css`, `.min.css`, `.min.css.map`):

| Sabor | Qué trae | `.min` / gzip |
|---|---|---|
| `bootstrap` | Todo | ≈ 409 KB / 54 KB |
| `bootstrap-grid` | Contenedores, filas, columnas y utilidades de flex/espaciado/display | ≈ 97 KB / 12 KB |
| `bootstrap-reboot` | Variables + Reboot | ≈ 35 KB / 6 KB |
| `bootstrap-utilities` | Variables + helpers + utilidades | ≈ 143 KB / 20 KB |

```html
<!-- CDN (con huella) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<!-- Local (sin integrity): la ruta es relativa a la página -->
<link href="css/bootstrap.min.css" rel="stylesheet">     <!-- desde index.html -->
<link href="../css/bootstrap.min.css" rel="stylesheet">  <!-- desde blog/entrada.html -->
```

Con npm + Vite: `import 'bootstrap/dist/css/bootstrap.min.css'`. Huella propia: `openssl dgst -sha384 -binary f.css | openssl base64 -A`.

### Dentro del archivo
Cabecera con licencia → `:root { --bs-… }` (**fuera de capas**) → `@layer colors, config, root, reboot, layout, content, forms, components, custom, helpers, utilities;` → modo oscuro → reglas en sus capas → `/*# sourceMappingURL=… */`.

### Trampas
- Editar `bootstrap.min.css` rompe su `integrity` y lo bloquea: tus cambios, en tu CSS, cargado después.
- Las variables de `:root` se cambian **sin capa** y **después** de Bootstrap.
- `bootstrap-grid` no trae colores: `bg-primary` no hace nada.
- Clases con `:` en tu CSS: `.md\:col-6` (o `CSS.escape('md:col-6')`); `2xl:` → `.\32 xl\:`.
- `btn-primary`, `text-muted`… son de v5: en v6 no existen.

---

## Módulo 51 — El JavaScript de Bootstrap a fondo ⚙️

> 👉 Lección práctica: `leccion-js-bootstrap.html` (Lección 44, con elementos creados al vuelo e inspector del módulo)

| Archivo | Qué lleva |
|---|---|
| `bootstrap.bundle.min.js` | Bootstrap + Floating UI + Vanilla Calendar Pro (≈ 262 KB / 70 KB gzip) |
| `bootstrap.min.js` | Solo Bootstrap; pide `@floating-ui/dom` y `vanilla-calendar-pro` por nombre (≈ 184 KB / 46 KB) |

Al cargarse: escuchadores **delegados en `document`** (los elementos añadidos después funcionan solos); en `load` arranca carruseles con `data-bs-autoplay="true"`, ScrollSpy, la pestaña `.active` y drawers abiertos; tooltips y popovers se crean al primer hover/foco.

```html
<!-- Un solo sitio con la URL -->
<script type="importmap">
{ "imports": { "bootstrap": "https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" } }
</script>
<script type="module">
  import { Toast } from 'bootstrap'
  const { Dialog } = await import('bootstrap')   // o bajo demanda
</script>
```

Sin bundle, el import map también mapea `@floating-ui/dom` y `vanilla-calendar-pro` (por ejemplo a `https://cdn.jsdelivr.net/npm/@floating-ui/dom@1/+esm`). Con npm: `npm i bootstrap@6.0.0-alpha.2 @floating-ui/dom vanilla-calendar-pro`; importar un componente ya activa su API de datos.

### Trampas
- **`file://`**: los módulos no cargan con doble clic → servidor local (Live Server, `python -m http.server`, `npx serve`).
- **Dos copias** (local + CDN, o la misma URL con `?v=2`): dos escuchadores, el panel se abre y se cierra a la vez y no hay error.
- No existe `window.bootstrap` (v5): importa las clases. Un `onclick=""` no las ve.
- `Componente.Default` y `Componente.DefaultType` dicen qué opciones acepta y de qué tipo.

---

¡A darle! 💪 Cuando termines cada lección, dime qué reto has hecho y lo revisamos juntos.
