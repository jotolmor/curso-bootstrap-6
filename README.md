# Aprender Bootstrap 6 de cero a experto

Un curso **gratuito y en español** para aprender Bootstrap 6 tocando código: 49 lecciones prácticas, 7 proyectos prácticos entre bloques, ejemplos con su código listo para copiar, laboratorios interactivos y un proyecto final. Sin registro, sin instalar nada: abres una página en el navegador y empiezas.

> **Versión:** Bootstrap **6.0.0-alpha.2**, cargado por CDN. Es una *alpha*: perfecta para aprender lo que viene, pero para un proyecto que tengas que entregar ya, Bootstrap 5.3 sigue siendo la versión estable.

## Qué vas a aprender

| Bloque | Temas |
|---|---|
| 🧱 **Fundamentos** | Plantilla base y gramática de clases, flexbox, grid, utilidades, formularios, navegación, JavaScript |
| 🧩 **Componentes** | Botones, tarjetas, tablas, modales, acordeones, pestañas, alertas, toasts, tooltips, popovers, offcanvas, scrollspy… |
| 🎨 **Diseño** | Colores y temas, modo oscuro, tipografía, degradados, efectos, hero, carruseles, sliders, 3D, menús, footers, galerías |
| 🚀 **Experto** | Personalización avanzada (variables, capas, Sass), accesibilidad, crear una web completa y convertirla en tema de WordPress y plantilla de Joomla |
| 🛠️ **Proyectos prácticos** | 7 proyectos entre bloques (perfil, web de un club, carta con identidad propia, landing de festival, tienda online, panel de administración y tu mini sistema de diseño), paso a paso y con rúbrica |
| 🏆 **Proyecto final** | *Café Aurora*: una landing page completa con todo lo aprendido |

Cada lección tiene demos en vivo con un botón **“Ver código”**, un reto al final y marca tu progreso en la portada (se guarda solo en tu navegador).

## Cómo usarlo

**Opción 1: abrirlo directamente.** Descarga el repositorio (botón verde *Code* → *Download ZIP*), descomprímelo y abre `index.html` en tu navegador.

**Opción 2: con un servidor local** (recomendado, algunos ejemplos funcionan mejor así):

```bash
git clone https://github.com/jotolmor/curso-bootstrap-6.git
cd curso-bootstrap-6
python -m http.server 5510
```

y abre <http://localhost:5510>.

**Cómo estudiar:**

1. Lee el módulo en [`MANUAL.md`](MANUAL.md) (la teoría).
2. Abre la lección HTML en el navegador y juega con ella.
3. Abre el mismo archivo en tu editor, cambia clases y recarga. ¡Rompe cosas!
4. Haz el reto del final de cada lección.

## Estructura

```
├── index.html            Portada del curso (el "campus"), con todas las lecciones
├── acerca.html           Acerca del curso y cómo colaborar
├── leccion-*.html        Las 49 lecciones
├── practica-*.html      7 proyectos prácticos entre bloques
├── proyecto-final.html   Proyecto final: landing page completa
├── MANUAL.md             Manual con la teoría de cada módulo
├── assets/               CSS y JS compartidos del campus (modo oscuro, código automático)
│   ├── bootstrap/        Bootstrap 6.0.0-alpha.2 (CSS y JS), servido desde el propio curso
│   └── bootstrap-icons/  Bootstrap Icons 1.13.2 (CSS y fuentes), también servido desde el curso
└── proyectos/
    ├── web-base/         La web de ejemplo que se construye en el curso
    ├── wordpress-tema/   La misma web convertida en tema de WordPress (+ .zip)
    ├── joomla-plantilla/ La misma web convertida en plantilla de Joomla (+ .zip)
    ├── blog/             Blog completo con PHP + MySQL: comentarios y panel de administración
    ├── inmobiliaria/     Web de inmobiliaria con PHP + MySQL y panel de gestión (y demo estática)
    ├── landing-page/     Landing page «Brújula» (HTML, CSS y JS)
    ├── portal/           Portal «Atalaya» de varias páginas (PHP y MySQL), con demo en portal/demo/
    └── tienda-online/    Tienda online «Hoja y Raíz» (PHP y MySQL): carrito, pedidos y panel, con demo en tienda-online/demo/
```

## Colaborar

El curso es gratis y lo seguiré actualizando a medida que Bootstrap 6 avance. Puedes ayudar así:

- **¿Has encontrado un error?** Abre un [issue](https://github.com/jotolmor/curso-bootstrap-6/issues) contando en qué lección y qué pasa.
- **¿Echas en falta una lección?** Propónla también como issue.
- **¿Quieres corregir algo tú?** Los *pull requests* son bienvenidos.
- **Compártelo** con quien esté aprendiendo diseño web.

## Licencia

- **Textos del curso** (lecciones, explicaciones y `MANUAL.md`): [CC BY-NC-SA 4.0](LICENSE). Puedes compartirlos y adaptarlos citando al autor, sin uso comercial y con la misma licencia.
- **Código de los ejemplos** (fragmentos de las lecciones, `assets/` y `proyectos/`): [MIT](LICENSE-CODE). Úsalo en tus proyectos, también comerciales.

Bootstrap es un proyecto independiente con su propia licencia (MIT, copia en `assets/bootstrap/LICENSE`); este curso no está afiliado al equipo de Bootstrap. Las páginas lo cargan desde `assets/bootstrap/` (y Bootstrap Icons, también MIT, desde `assets/bootstrap-icons/`) y no desde un CDN, para que las visitas no se conecten a servidores de terceros; los ejemplos para copiar siguen usando el CDN, que es lo más cómodo para empezar.

© 2026 Jorge · [@jotolmor](https://github.com/jotolmor)
