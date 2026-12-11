# 🔑 Llave Azul · Web de una inmobiliaria

Proyecto de ejemplo del curso de Bootstrap 6: una web **completa** de inmobiliaria con
**Bootstrap 6 + HTML + CSS + JavaScript** por delante y **PHP + MySQL** por detrás.

| Parte | Qué hace |
|---|---|
| **Portada** (`index.php`) | Buscador rápido (comprar/alquilar, tipo, zona) e inmuebles destacados. |
| **Listado** (`inmuebles.php`) | Filtros por operación, tipo, zona, precio, habitaciones y texto; orden y paginación. |
| **Ficha** (`inmueble.php?id=N`) | Galería de fotos (carrusel), datos, certificado energético, equipamiento y formulario de contacto. |
| **Contacto** (`contacto.php`) | Formulario general («quiero vender mi casa»). Los mensajes se guardan en MySQL. |
| **Panel** (`admin/`) | Login, alta/edición/borrado de inmuebles con subida de fotos y bandeja de mensajes. |
| **Demo estática** (`demo/`) | El listado y la ficha **sin PHP ni MySQL**, para verla en GitHub Pages. |

> 👀 **¿Solo quieres verla?** Abre la demo estática:
> <https://jotolmor.github.io/curso-bootstrap-6/proyectos/inmobiliaria/demo/>
> (filtra y abre fichas; los formularios no envían nada).

---

## 1. Lo que necesitas

- **XAMPP** (gratis, para Windows, Mac y Linux): trae Apache, PHP y MySQL (MariaDB) juntos.
  Descárgalo de <https://www.apachefriends.org/es/> con **PHP 8.1 o más nuevo**.
- Un editor de código (por ejemplo, Visual Studio Code).
- Este repositorio descargado (botón verde **Code → Download ZIP** en GitHub, o `git clone`).

## 2. Instalación paso a paso (XAMPP)

1. **Abre el panel de XAMPP** y pulsa **Start** en **Apache** y en **MySQL**. Los dos tienen que ponerse en verde.
2. **Copia la carpeta del curso** dentro de `htdocs` (en Windows suele ser `C:\xampp\htdocs`,
   en Mac `/Applications/XAMPP/htdocs`). Te queda así:
   ```
   htdocs/
   └── curso-bootstrap-6/
       ├── assets/            ← aquí está Bootstrap (la web lo usa)
       └── proyectos/
           └── inmobiliaria/  ← este proyecto
   ```
   > ¿Quieres copiar **solo** la carpeta `inmobiliaria`? Mira el apartado 6.
3. **Crea la base de datos.** Abre <http://localhost/phpmyadmin>, ve a la pestaña **Importar**,
   elige el archivo `proyectos/inmobiliaria/database/inmobiliaria.sql` y pulsa **Importar** (abajo del todo).
   Verás a la izquierda la base de datos `inmobiliaria` con 5 tablas.
4. **Abre la web:** <http://localhost/curso-bootstrap-6/proyectos/inmobiliaria/>
5. **Entra al panel:** <http://localhost/curso-bootstrap-6/proyectos/inmobiliaria/admin/>
   - Email: `admin@llaveazul.test`
   - Contraseña: `admin1234`

¡Ya está! Con XAMPP no hay que tocar `config.php`: usa el usuario `root` sin contraseña, que es lo que trae XAMPP.

### Si algo falla

| Lo que ves | Qué pasa y cómo se arregla |
|---|---|
| «No se puede conectar con la base de datos» | MySQL está apagado en XAMPP, o no has importado el `.sql`. |
| La web sale **sin estilos** | No encuentra Bootstrap: revisa que `assets/` está dos carpetas por encima (paso 2) o lee el apartado 6. |
| Sale el código PHP en vez de la web | Has abierto el archivo con doble clic (`file://...`). Ábrela siempre con `http://localhost/...`. |
| Las fotos que subes no se guardan | La carpeta `uploads/` necesita permiso de escritura (en Mac/Linux: `chmod 775 uploads`). |
| Acentos raros (`jardÃ­n`) | Has importado el `.sql` con otro juego de caracteres. Vuelve a importarlo con **utf-8**. |

### Sin XAMPP (para quien ya usa la terminal)

Con PHP 8.1+ y MySQL/MariaDB instalados, desde la **raíz del repositorio**:

```bash
mysql -u root -p < proyectos/inmobiliaria/database/inmobiliaria.sql
php -S localhost:8000
# y abre http://localhost:8000/proyectos/inmobiliaria/
```

Si tu usuario de MySQL no es `root` sin contraseña, crea `proyectos/inmobiliaria/config.local.php`:

```php
<?php
define('DB_USER', 'mi_usuario');
define('DB_PASS', 'mi_clave');
```

## 3. Cómo está hecho (el mapa)

```
inmobiliaria/
├── index.php, inmuebles.php, inmueble.php, contacto.php   ← páginas públicas
├── admin/
│   ├── login.php, salir.php         ← entrar y salir
│   ├── index.php                    ← lista de inmuebles
│   ├── inmueble.php                 ← alta y edición (con fotos)
│   ├── borrar.php                   ← borrar (solo por POST)
│   └── mensajes.php                 ← mensajes del formulario
├── includes/
│   ├── arranque.php                 ← lo primero que carga cada página
│   ├── db.php                       ← conexión PDO
│   ├── funciones.php                ← consultas, validación, CSRF, fotos...
│   ├── cabecera.php, pie.php        ← el HTML común (menú y pie)
│   ├── tarjeta.php                  ← tarjeta de un inmueble
│   └── form-contacto.php            ← formulario de contacto reutilizable
├── assets/css/inmobiliaria.css      ← colores de la marca y 4 detalles
├── assets/js/                       ← modo oscuro, «ordenar por», confirmaciones
├── database/inmobiliaria.sql        ← tablas + datos de ejemplo
├── uploads/                         ← fotos subidas desde el panel
├── demo/                            ← versión estática (HTML + JS, sin PHP)
└── config.php                       ← datos de conexión y ajustes
```

**La base de datos** tiene 5 tablas: `zonas`, `inmuebles`, `fotos` (varias por inmueble),
`mensajes` y `usuarios`. Abre el `.sql`: está comentado línea a línea.

### Las piezas de Bootstrap 6 que usa

Navbar con `drawer` en el móvil · rejilla con `md:col-*` · `card` + `stretched-link` ·
`form-field`, `form-control`, `check`, `switch` y botones `btn-check` · `data-bs-validate` ·
`carousel` · `breadcrumb` · `pagination` · `table` · `alert` y `badge` con `theme-*` ·
modo oscuro con `data-bs-theme` · Bootstrap Icons.

### Las ideas de PHP y MySQL que vas a ver

1. **Consultas preparadas con PDO.** Lo que escribe el usuario nunca se pega dentro del SQL:
   va aparte, en `execute([...])`. Así se evita la **inyección SQL**. Mira `buscarInmuebles()`
   en `funciones.php`: el `WHERE` se construye con trozos fijos y los valores van en un array.
2. **Escapar al pintar.** Todo dato sale por `e()` (`htmlspecialchars`). Así nadie puede
   colar `<script>` en un título o un mensaje (**XSS**).
3. **Validar dos veces.** En el navegador (`data-bs-validate`, para avisar rápido) y en PHP
   (la de verdad, porque el JavaScript se puede saltar).
4. **Patrón PRG** (Post → Redirect → Get): tras guardar, la página redirige. Si recargas, no se envía otra vez.
5. **Token CSRF** en todos los formularios que cambian algo: otra web no puede enviarlos en tu nombre.
6. **Contraseñas con `password_hash()` / `password_verify()`**. En la base de datos solo hay una huella.
7. **Subida de fotos segura**: se comprueba el tipo **real** del archivo, el tamaño y se le pone
   un nombre aleatorio. En `uploads/` hay un `.htaccess` que impide ejecutar código.
8. **Campo trampa** (honeypot) en el formulario de contacto contra robots de spam.

## 4. Ejercicios para practicar

1. Añade un filtro **«Con terraza»** (casilla `check`) al listado. Pista: `leerFiltros()` y `buscarInmuebles()`.
2. Muestra en la ficha un **mapa** de OpenStreetMap con un `<iframe>` dentro de un `ratio ratio-16x9`.
3. Añade la tabla `favoritos` y un botón ♡ en cada tarjeta (guárdalos en la sesión o en `localStorage`).
4. En el panel, permite **cambiar el orden de las fotos** (columna `orden`).
5. Crea una página `admin/zonas.php` para dar de alta y borrar zonas.
6. Envía un email al recibir un mensaje (con la función `mail()` o con PHPMailer).

## 5. Antes de publicarla en internet

Esta web está pensada para **aprender en tu ordenador**. Si un día la subes a un hosting:

- Cambia la contraseña del panel (o crea otro usuario y borra el de prueba) y quita la línea
  «Datos de prueba» de `admin/login.php`.
- Pon `MODO_DESARROLLO` a `false` (en `config.local.php`) para no mostrar errores.
- Usa un usuario de MySQL propio con contraseña, nunca `root`.
- Activa HTTPS en tu hosting.
- Añade un aviso legal y una política de privacidad de verdad: el formulario guarda datos personales.

## 6. Usar el proyecto fuera del repositorio del curso

La web busca Bootstrap en `../../assets` (la carpeta `assets/` del curso). Si copias **solo**
la carpeta `inmobiliaria`:

1. Crea dentro una carpeta `vendor/` y copia en ella `assets/bootstrap` y `assets/bootstrap-icons` del curso.
2. Crea `config.local.php` con:
   ```php
   <?php
   define('RUTA_BOOTSTRAP', 'vendor');
   ```

La demo estática (`demo/`) usa siempre las rutas del repositorio; cámbialas a mano si la mueves.

## 7. La demo estática

`demo/index.html` y `demo/inmueble.html` son la misma web sin servidor: los inmuebles están en
`demo/datos.js` y el filtrado lo hace `demo/demo.js` en el navegador. Sirve para enseñarla en
GitHub Pages y para comparar: **lo que en PHP hace el servidor, aquí lo hace JavaScript**.
Si cambias los datos de ejemplo del `.sql`, `datos.js` no se actualiza solo.

---

Código bajo licencia [MIT](../../LICENSE-CODE). Los inmuebles, direcciones y personas son inventados;
las fotos son de muestra de [picsum.photos](https://picsum.photos).
