# 📓 Cuaderno de Código: un blog con Bootstrap 6, PHP y MySQL

Proyecto de ejemplo del curso. Es un blog completo y funcional:

- **Parte pública:** portada con entrada destacada, rejilla de tarjetas, paginación, categorías, buscador, página de cada entrada con migas de pan, "sigue leyendo" y **comentarios** (con moderación y trampa anti-spam). Tema claro y oscuro.
- **Panel de administración:** acceso con usuario y contraseña, resumen con cifras, crear/editar/borrar entradas (borrador o publicada), moderar comentarios, gestionar categorías y cambiar tu contraseña.

| Parte | Tecnología |
| --- | --- |
| Diseño | Bootstrap 6.0.0-alpha.2 + Bootstrap Icons (copiados en `assets/vendor/`, sin CDN) |
| Interacción | JavaScript propio, muy corto (`assets/js/blog.js`) |
| Servidor | PHP 8.1 o superior, sin frameworks ni Composer |
| Datos | MySQL o MariaDB, con PDO y consultas preparadas |

👀 **Demo estática:** abre [`demo/index.html`](demo/index.html) (o la versión publicada del curso en `proyectos/blog/demo/`). Es una "foto" en HTML: se ve igual, pero el buscador, los comentarios y el panel solo funcionan cuando lo instalas.

---

## Instalarlo en tu ordenador con XAMPP (paso a paso)

1. **Instala XAMPP** desde [apachefriends.org](https://www.apachefriends.org/es/) (trae Apache, PHP y MariaDB). Elige una versión con PHP 8.1 o superior.
2. Abre el **panel de control de XAMPP** y pulsa **Start** en **Apache** y en **MySQL**. Los dos deben ponerse en verde.
3. **Copia la carpeta `blog`** (esta misma) dentro de la carpeta `htdocs` de XAMPP:
   - Windows: `C:\xampp\htdocs\blog`
   - macOS: `/Applications/XAMPP/htdocs/blog`
   - Linux: `/opt/lampp/htdocs/blog`
4. **Crea la base de datos:** entra en <http://localhost/phpmyadmin>, pulsa la pestaña **Importar**, elige el archivo `blog/sql/blog.sql` y pulsa **Continuar** (o **Importar**). Se crea la base `blog_bootstrap` con cuatro tablas y entradas de ejemplo.
5. **Abre el blog:** <http://localhost/blog/>
6. **Entra en el panel:** <http://localhost/blog/admin/> con
   - email: `admin@blog.local`
   - contraseña: `cambiame123`

   y cámbiala enseguida en **Mi cuenta**.

> ¿No conecta? Revisa `config.php`. Viene preparado para XAMPP recién instalado (usuario `root` sin contraseña). Si tu MySQL tiene contraseña o usa otro puerto, cámbialo ahí.

### Sin XAMPP (si ya tienes PHP y MySQL)

```bash
mysql -u root -p < sql/blog.sql      # crea la base de datos
php -S localhost:8000                # desde la carpeta blog
```

y abre <http://localhost:8000>. Los datos de conexión también se pueden pasar con las variables de entorno `BLOG_DB_HOST`, `BLOG_DB_PORT`, `BLOG_DB_NAME`, `BLOG_DB_USER` y `BLOG_DB_PASS`.

---

## Qué hay en cada archivo

```
blog/
├── config.php              Datos de conexión a MySQL y del sitio (nombre, entradas por página)
├── index.php               Portada, categorías (?categoria=) y búsqueda (?q=), con paginación
├── post.php                Una entrada + comentarios + formulario para comentar
├── inc/                    Piezas que comparten todas las páginas (no se abren solas)
│   ├── app.php             Arranque: configuración, sesión, base de datos y funciones
│   ├── db.php              Conexión PDO y la función consulta()
│   ├── funciones.php       e() para escapar, slugs, fechas, CSRF, avisos, paginación...
│   ├── cabecera.php        <head> + barra de navegación (con drawer en móvil)
│   ├── lateral.php         Buscador, categorías y entradas recientes
│   └── pie.php             Pie y scripts
├── admin/                  Panel de administración (todo exige iniciar sesión)
│   ├── entrar.php / salir.php
│   ├── index.php           Cifras + tabla de entradas con filtro por estado
│   ├── editar.php          Crear y editar entradas
│   ├── borrar.php          Borrar una entrada (solo por POST)
│   ├── comentarios.php     Aprobar, ocultar y borrar comentarios
│   ├── categorias.php      Crear, renombrar y borrar categorías
│   ├── cuenta.php          Cambiar tu nombre y tu contraseña
│   └── inc/                Cabecera y pie del panel (menú lateral, diálogo de confirmación)
├── assets/
│   ├── css/blog.css        Color de marca y detalles propios encima de Bootstrap
│   ├── js/blog.js          Tema claro/oscuro, validación, tooltips y diálogo de "¿seguro?"
│   └── vendor/             Bootstrap y Bootstrap Icons
├── sql/blog.sql            Tablas y datos de ejemplo
└── demo/                   Demo estática en HTML + generar-demo.php para rehacerla
```

## La base de datos

```
usuarios 1───N posts N───1 categorias
                 │
                 1
                 │
                 N
            comentarios
```

- Borrar una **entrada** borra sus comentarios (`ON DELETE CASCADE`).
- Borrar una **categoría** deja sus entradas "sin categoría" (`ON DELETE SET NULL`).
- Un **comentario** nuevo entra con `aprobado = 0` y no se ve hasta que lo apruebas en el panel.
- Una **entrada** en `borrador` no aparece en el blog. La primera vez que la publicas se guarda la fecha en `publicado_en`.

## Seguridad: lo que ya hace y por qué

| Riesgo | Cómo se evita | Dónde mirarlo |
| --- | --- | --- |
| Inyección SQL | Todas las consultas son preparadas con marcadores (`:slug`) | `inc/db.php` → `consulta()` |
| XSS (colar JavaScript) | Todo lo que se pinta pasa por `e()` (`htmlspecialchars`). El contenido de las entradas es texto, no HTML | `inc/funciones.php` |
| Contraseñas robadas | Se guarda el hash con `password_hash()` y se comprueba con `password_verify()` | `admin/entrar.php`, `admin/cuenta.php` |
| Robo de sesión | `session_regenerate_id()` al entrar y cookie `HttpOnly` + `SameSite=Lax` | `inc/app.php` |
| CSRF (que otra web envíe formularios por ti) | Cada formulario lleva un token secreto que se comprueba | `csrf_campo()` y `csrf_comprobar()` |
| Spam en comentarios | Campo trampa invisible + moderación antes de publicar | `post.php` |
| Fuerza bruta | Espera de 1 segundo tras cada contraseña incorrecta | `admin/entrar.php` |
| Ver archivos internos | `.htaccess` con `Require all denied` en `inc/`, `admin/inc/` y `sql/` | |

**Antes de subirlo a un hosting de verdad:** pon `'depurar' => false` en `config.php`, crea un usuario de MySQL solo para el blog (no uses `root`), usa HTTPS y cambia la contraseña del panel.

## Cómo se escriben las entradas

El contenido se guarda como **texto sencillo**, no como HTML (así nadie puede colar código):

```text
Un párrafo. Deja una línea en blanco para empezar otro.

## Esto es un subtítulo

- Esto es
- una lista

Puedes usar **negrita** y `código`.
```

## Ideas para ampliarlo

1. **Subir imágenes** desde el panel en vez de pegar una URL (`<input type="file">`, `move_uploaded_file()` y comprobar el tipo y el tamaño).
2. **Etiquetas** además de categorías (tabla `etiquetas` + tabla intermedia `post_etiqueta`).
3. **Varios autores** con roles (administrador / editor).
4. **Fuente RSS** en `rss.php` para que te sigan con un lector.
5. **Editor Markdown** completo con una librería como Parsedown.
6. **Búsqueda mejor** con un índice `FULLTEXT` de MySQL y `MATCH ... AGAINST`.

## Volver a generar la demo estática

Si cambias el diseño o las entradas de ejemplo, desde la carpeta `blog`:

```bash
php demo/generar-demo.php
```

Arranca un servidor PHP en modo demo, guarda cada página como `.html` en `demo/` y lo apaga.

## Licencia

Código bajo licencia MIT, como el resto de los ejemplos del curso (ver `LICENSE-CODE` en la raíz del repositorio). Bootstrap y Bootstrap Icons, MIT (sus licencias están en `assets/vendor/`). Las fotos de ejemplo vienen de [Picsum](https://picsum.photos/).
