# 🧭 Proyecto: landing page «Brújula»

Una **landing page** completa para una app ficticia que organiza el estudio. Es una sola página larga cuyo único objetivo es convencer y llevar a la persona a un botón: **«Pruébala gratis»**.

- **Tecnologías:** HTML, CSS y JavaScript sin frameworks, con **Bootstrap 6** (alpha) y **Bootstrap Icons**.
- **Sin servidor:** se abre con doble clic o se publica tal cual en GitHub Pages.
- **Sin imágenes ni fuentes externas:** la «captura» de la app está hecha con HTML, y la letra es la del sistema. Carga rápido y no avisa a terceros de quién la visita.
- **Nivel:** al acabar el Bloque 4 del curso (necesitas grid, utilidades, tarjetas, menús, acordeones y formularios).

👉 **Verla funcionando:** abre `index.html` (en la web del curso: `proyectos/landing-page/`).

---

## 📁 Archivos

```
landing-page/
├── index.html      ← toda la página
├── css/estilos.css ← solo lo que Bootstrap no trae (≈120 líneas)
├── js/main.js      ← tema oscuro, menú, contadores, precios y formulario
└── README.md       ← esta guía
```

Bootstrap e iconos se cargan desde la carpeta `assets/` del curso (`../../assets/...`), sin CDN. **Si te llevas la carpeta suelta**, cambia esas tres líneas por las del CDN:

```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
<!-- …y al final del body: -->
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
```

---

## 🧱 Anatomía de una landing page

Casi todas las landing de producto siguen este guion. Cada bloque responde a una duda de quien visita:

| # | Sección | Pregunta que responde | Componentes de Bootstrap |
|---|---------|----------------------|--------------------------|
| 1 | Cabecera | ¿Dónde estoy? | `navbar`, `lg:navbar-expand`, `navbar-translucent`, `drawer` |
| 2 | Hero | ¿Qué es y por qué me importa? | grid, `badge`, botones, `avatar-stack`, `card`, `progress` |
| 3 | Franja de confianza | ¿Alguien más lo usa? | utilidades flex, iconos |
| 4 | Funciones | ¿Qué hace exactamente? | `row-cols-*`, `card`, `bg-subtle-*` |
| 5 | Cómo funciona | ¿Es difícil empezar? | grid, lista ordenada |
| 6 | Cifras | ¿Funciona de verdad? | `<dl>`, `flex-column-reverse` |
| 7 | Opiniones | ¿Qué dicen otros como yo? | `card`, `figure` + `blockquote`, `avatar` |
| 8 | Precios | ¿Cuánto cuesta? | `btn-group` + `btn-check`, `card` |
| 9 | Preguntas | ¿Y si…? | `accordion` con `<details>` |
| 10 | Llamada final | Vale, ¿cómo empiezo? | `form-field`, `form-control-lg`, `invalid-feedback` |
| 11 | Pie | Lo demás | grid, `nav` |

---

## 🪜 Paso a paso

Intenta hacer cada paso tú antes de mirar el código. Abre `index.html` en tu editor: cada sección empieza con un comentario `<!-- ===== N. NOMBRE ===== -->` para que la encuentres.

### Paso 1 · El esqueleto

Plantilla HTML con `lang="es"`, `viewport`, `<title>` y `<meta name="description">` (lo que sale en Google). Añade:

- Un **enlace para saltar al contenido** (`visually-hidden-focusable`): solo aparece al tabular, y es muy útil con teclado.
- Un `<script>` pequeño en el `<head>` que aplica el tema guardado **antes de pintar**. Si lo pusieras al final, la página parpadearía en blanco antes de ponerse oscura.
- Un `<main id="contenido">` con una `<section>` por bloque, cada una con su `id` y `aria-labelledby` apuntando a su título.

### Paso 2 · La cabecera fija

Una `navbar` con tres partes: marca, menú y acciones.

- `lg:navbar-expand`: a partir de 992 px los enlaces salen en fila; por debajo, en un `<dialog class="drawer">` que se abre con el botón ☰ (`data-bs-toggle="drawer"`). **El mismo HTML sirve para las dos versiones.**
- `navbar-translucent` da el efecto de cristal esmerilado al bajar.
- El botón de tema y «Pruébala gratis» van **fuera** del drawer para que se vean siempre. En el móvil más estrecho el CTA se esconde (`d-none sm:d-inline-flex`) y aparece otra copia dentro del menú (`sm:d-none`).
- En el CSS, `section[id] { scroll-margin-top: 4.5rem }` evita que la barra tape el título al saltar a una sección.

### Paso 3 · El hero

Dos columnas `lg:col-6` que en el móvil se apilan:

- **Izquierda:** insignia de novedad, titular con un trozo en degradado (`.texto-marca` usa `background-clip: text`), subtítulo, dos botones (principal `btn-solid` y secundario `btn-outline`) y la **prueba social** (avatares + estrellas).
- **Derecha:** la maqueta de la app, hecha con una `card`, una lista y una `progress`. Como es decoración, lleva `aria-hidden="true"` e `inert`: los lectores de pantalla la saltan y no se puede tabular dentro.

> 💡 Un titular bueno habla del **beneficio** («Aprende más»), no de la función («App con algoritmo de repetición espaciada»).

### Paso 4 · Franja de confianza

Una lista `d-flex flex-wrap justify-content-center gap-8`. Aquí usamos nombres inventados en texto: **nunca pongas logos de empresas reales** que no sean clientes de verdad.

### Paso 5 · Funciones

`row row-cols-1 md:row-cols-2 lg:row-cols-3`: una columna en el móvil, dos en tableta y tres en escritorio, **sin tocar cada tarjeta**. Cada `card h-100` (todas igual de altas) lleva un icono dentro de una caja `bg-subtle-*` + `fg-*` del mismo color.

### Paso 6 · Cómo funciona y cifras

- Los pasos son una `<ol>` (el orden importa) con `list-unstyled` y un círculo numerado (`.paso-num`).
- Las cifras son una lista de definiciones `<dl>`. En el HTML el `<dt>` (la etiqueta) va antes que el `<dd>` (el número), como pide el estándar; con `d-flex flex-column-reverse` lo pintamos al revés, con el número arriba.
- El tamaño del número usa `clamp(2rem, 8vw, 3rem)` en el CSS: con `fs-5xl` fijo, «850.000» se salía de la pantalla en un móvil de 390 px.

### Paso 7 · Opiniones

Cada opinión es un `<figure>` con `<blockquote>` (la cita) y `<figcaption>` (quién la dice): es la forma semántica de marcar una cita con autor. Las estrellas llevan `aria-label="5 de 5 estrellas"` para que no se lean como «estrella estrella estrella…».

### Paso 8 · Precios con interruptor mensual / anual

- El selector son **radios** con aspecto de botón: `btn-group` + `label.btn-check` con el `<input type="radio">` dentro. Funcionan con teclado (flechas) sin JavaScript.
- Cada precio guarda sus dos valores en atributos: `data-precio-mensual="4,99" data-precio-anual="3,99"`. El JS solo lee el que toca y lo escribe.
- El plan recomendado se destaca con borde de color (`.precio-destacado`) y una insignia. Destaca **uno**, no todos.

### Paso 9 · Preguntas frecuentes

El acordeón de Bootstrap 6 son `<details>` nativos: funciona **sin JavaScript**. Al darles a todos el mismo `name="faq"`, el navegador cierra uno al abrir otro.

### Paso 10 · La llamada final

Un bloque con degradado y un formulario de una sola línea (correo + botón). Con `novalidate` desactivamos los globos del navegador y validamos en `main.js`:

- Si el correo no es válido, añadimos `is-invalid` al campo: Bootstrap lo pinta en rojo y muestra el `.invalid-feedback` que va justo detrás.
- El aviso de éxito está en un `<p role="status">`: el lector de pantalla lo lee solo.

> ⚠️ **Es una demostración: no envía nada.** Para recoger correos de verdad necesitas un servidor (PHP, Node…) o un servicio de formularios, y avisar de cómo tratas los datos (RGPD).

### Paso 11 · El pie

Grid de 4 + 2 + 2 + 2 + 2 columnas en escritorio (`lg:col-4`, `lg:col-2`) que se queda en parejas `col-6` en el móvil. Cada grupo de enlaces es un `<nav>` con su título.

---

## ⚙️ Qué hace `js/main.js`

| # | Función | Idea clave |
|---|---------|-----------|
| 1 | Modo claro / oscuro | Cambia `data-bs-theme` en `<html>` y lo guarda en `localStorage`. Bootstrap 6 hace el resto con `light-dark()`. |
| 2 | Cerrar el menú al pulsar un enlace | Si el drawer está abierto y el clic fue en un `<a>`, pulsamos su botón de cerrar. |
| 3 | Línea bajo la cabecera y botón «volver arriba» | Según `window.scrollY`. |
| 4 | Enlace activo del menú | `IntersectionObserver` con `rootMargin: '-45% 0px -50% 0px'`: una franja fina en el centro de la pantalla. |
| 5 | Aparición al hacer scroll | Añade `.visible` una sola vez. El CSS solo anima si hay JS (clase `.js`) **y** la persona no pidió «reducir movimiento». |
| 6 | Contadores | `requestAnimationFrame` + `Intl.NumberFormat('es-ES')` para poner los puntos de miles. El HTML ya trae el número final por si no hay JS. |
| 7 | Precios | Escucha `change` en el `<fieldset>` y cambia los textos. |
| 8 | Formulario | `checkValidity()`, `is-invalid`, `aria-invalid` y mensaje en `role="status"`. |
| 9 | Año del pie | `new Date().getFullYear()`. |

---

## 🎨 Hazla tuya

1. **Color de marca:** cambia las variables `--bs-primary-*` al principio de `css/estilos.css`. Todos los botones, insignias y enlaces «primary» cambian a la vez.
2. **Textos:** cambia el producto por el tuyo. Empieza por el titular del hero: si no se entiende en 5 segundos qué ofreces, reescríbelo.
3. **Fotos:** si quieres una captura real en el hero, sustituye la maqueta por un `<img>` con `width`, `height` y un `alt` que la describa.

## 🚀 Ampliaciones

- Añade un **carrusel** de opiniones en el móvil (Lección de carrusel).
- Abre un **modal** con un vídeo de demostración desde «Ver cómo funciona».
- Haz que el formulario **envíe de verdad** con PHP o un servicio externo.
- Añade un **banner de cookies** si incluyes analítica.
- Pasa la página por Lighthouse (DevTools → Lighthouse) y busca el 100 en accesibilidad.

## ✅ Autoevaluación

- [ ] En un móvil de 390 px no hay scroll horizontal.
- [ ] Puedo recorrer toda la página solo con el teclado y ver dónde estoy (foco visible).
- [ ] El modo oscuro se recuerda al recargar y no parpadea.
- [ ] Con «reducir movimiento» activado, nada se anima.
- [ ] El formulario avisa del error en texto, no solo en rojo.
- [ ] Sin JavaScript, la página se sigue leyendo entera (prueba a desactivarlo).

---

*Brújula, sus centros y sus opiniones son ficticios. Código bajo licencia MIT, como el resto de `proyectos/` del curso.*
