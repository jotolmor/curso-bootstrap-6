# Portal Atalaya · Web de varias páginas con PHP y MySQL

Proyecto de ejemplo del curso de Bootstrap 6: el portal de una consultoría digital **ficticia**, con páginas públicas, noticias que salen de una base de datos, formulario de contacto, registro, inicio de sesión y un área privada.

👀 **Demostración** (solo la parte visual, sin PHP): [jotolmor.github.io/curso-bootstrap-6/proyectos/portal/demo/](https://jotolmor.github.io/curso-bootstrap-6/proyectos/portal/demo/)

| Tecnología | Para qué |
|---|---|
| **Bootstrap 6** + Bootstrap Icons | Diseño, componentes y responsive |
| **HTML y CSS** | Estructura y estilos propios (`assets/css/portal.css`) |
| **JavaScript** | Comodidades: validar en el navegador, cerrar el menú móvil (`assets/js/portal.js`) |
| **PHP 8.1+** | Plantillas compartidas, formularios, sesiones, usuarios |
| **MySQL / MariaDB** | Servicios, noticias, usuarios y mensajes |

## Qué tiene

- **Páginas públicas:** Inicio, Quiénes somos, Servicios (listado y ficha), Noticias (listado con categorías, buscador y paginación, y ficha), Contacto.
- **Cuentas:** registro, entrar y salir. Contraseñas con `password_hash()`.
- **Área privada:** panel con tus mensajes y perfil (cambiar nombre y contraseña).
- **Administración:** la cuenta con rol `admin` ve los mensajes que llegan por el formulario y los marca como leídos.
- **Una sola cabecera y un solo pie** para todas las páginas (`includes/cabecera.php` y `includes/pie.php`).

## Estructura

```
portal/
├── config.php              ← lo único que tienes que tocar (base de datos)
├── index.php               Inicio
├── quienes-somos.php
├── servicios.php           Listado de servicios
├── servicio.php            Un servicio (servicio.php?slug=diseno-web)
├── noticias.php            Listado con filtro, buscador y paginación
├── noticia.php             Una noticia (noticia.php?slug=…)
├── contacto.php            Formulario → tabla "mensajes"
├── registro.php · entrar.php · salir.php
├── no-encontrado.php       Página 404
├── area/                   Área privada (hay que iniciar sesión)
│   ├── index.php           Panel
│   ├── perfil.php          Cambiar nombre y contraseña
│   └── mensajes.php        Solo administración
├── includes/               Piezas que usan todas las páginas
│   ├── arranque.php        Lo primero que carga cada página
│   ├── funciones.php       e(), url(), CSRF, avisos, sesión…
│   ├── bd.php              Conexión PDO y consultas preparadas
│   ├── cabecera.php · pie.php · tarjeta-noticia.php
├── assets/css/portal.css · assets/js/portal.js
├── sql/portal.sql          Base de datos con datos de ejemplo
├── herramientas/generar-demo.php   Crea la demo estática (opcional)
└── demo/                   La demo estática (HTML generado; no lo edites a mano)
```

## Instalación paso a paso con XAMPP

XAMPP trae todo lo necesario (Apache, PHP y MySQL) en un solo instalador, para Windows, macOS y Linux.

1. **Instala XAMPP** desde [apachefriends.org](https://www.apachefriends.org/es/) (versión con PHP 8.1 o superior).
2. **Arranca Apache y MySQL**: abre el *XAMPP Control Panel* y pulsa **Start** en las dos filas. Se ponen en verde.
3. **Copia el curso dentro de `htdocs`**: la carpeta `htdocs` está dentro de la de XAMPP (en Windows, `C:\xampp\htdocs`; en macOS, `/Applications/XAMPP/htdocs`). Copia ahí la carpeta entera del curso, `curso-bootstrap-6`.
   > ¿Por qué el curso entero y no solo `portal`? Porque el portal usa la copia de Bootstrap que está en `curso-bootstrap-6/assets/`. Si quieres llevarte solo el portal, mira «Llevarte el portal a otro sitio» más abajo.
4. **Crea la base de datos**:
   1. Abre [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
   2. Pestaña **Importar** → **Seleccionar archivo** → elige `proyectos/portal/sql/portal.sql` → botón **Importar** (abajo del todo).
   3. A la izquierda aparece la base `portal_atalaya` con sus 5 tablas.
5. **Abre el portal**: [http://localhost/curso-bootstrap-6/proyectos/portal/](http://localhost/curso-bootstrap-6/proyectos/portal/)

No hace falta tocar `config.php`: ya viene con los datos de XAMPP (usuario `root` sin contraseña). Si tu MySQL tiene contraseña o usas otro puerto, cámbialo ahí.

### Cuentas de prueba

| Correo | Contraseña | Rol |
|---|---|---|
| admin@example.com | Admin1234 | admin (ve los mensajes recibidos) |
| ana@example.com | Demo1234 | usuario |

También puedes crear tu propia cuenta desde **Crear cuenta**.

### Sin XAMPP (si ya tienes PHP y MySQL)

```bash
mysql -u root -p < proyectos/portal/sql/portal.sql
php -S localhost:8000          # desde la carpeta raíz del curso
```

Y abre [http://localhost:8000/proyectos/portal/](http://localhost:8000/proyectos/portal/). Ajusta usuario y contraseña en `config.php`.

### Si algo falla

| Lo que ves | Qué hacer |
|---|---|
| «No hay conexión con la base de datos» | MySQL no está en marcha, no has importado `portal.sql` o los datos de `config.php` no coinciden. |
| La página sale sin estilos | Bootstrap no está donde dice `ruta_bootstrap` en `config.php`. |
| Salen letras raras («DiseÃ±o») | Vuelve a importar `portal.sql`: el archivo ya le dice a MySQL que está en UTF-8. |
| «El formulario ha caducado» | La sesión se renovó. Recarga la página y vuelve a enviar. |

## Cómo funciona (recorrido por el código)

**1. Cada página empieza igual.** Carga el arranque, pide sus datos y pinta cabecera, contenido y pie:

```php
<?php
require __DIR__ . '/includes/arranque.php';         // configuración, sesión y funciones

$servicios = consultar('SELECT * FROM servicios ORDER BY orden');

$titulo = 'Servicios';                              // la cabecera usa estas variables
require __DIR__ . '/includes/cabecera.php';
?>
  … HTML de la página con <?= e($servicio['titulo']) ?> …
<?php require __DIR__ . '/includes/pie.php'; ?>
```

Cambias el menú en `cabecera.php` y cambia en todas las páginas.

**2. Los datos llegan con consultas preparadas.** Nunca se pega lo que escribe el usuario dentro del SQL; va aparte, en el lugar de cada `?`:

```php
$noticia = consultar_uno('SELECT * FROM noticias WHERE slug = ?', [$_GET['slug']]);
```

**3. Todo lo que se pinta pasa por `e()`**, que convierte `<` en `&lt;`. Así, si alguien escribe `<script>` en el formulario de contacto, se ve como texto y no se ejecuta.

**4. Los formularios siguen el patrón POST → validar → redirigir.** Mira `contacto.php`: si hay errores se vuelve a pintar el formulario con los datos y los mensajes; si todo va bien, se guarda y se redirige (así, recargar no lo envía dos veces).

### La seguridad que ya trae

- [x] Contraseñas con `password_hash()` / `password_verify()` (nunca en claro).
- [x] Consultas preparadas con PDO contra la **inyección SQL**.
- [x] `e()` en todas las salidas contra el **XSS**.
- [x] Token **CSRF** en todos los formularios que cambian datos (también en «Salir»).
- [x] Sesión renovada al entrar (`session_regenerate_id`) y cookies `HttpOnly` y `SameSite`.
- [x] Mismo mensaje si el correo no existe o la contraseña está mal; freno tras 5 intentos fallidos.
- [x] El rol de administración se comprueba **en el servidor** (`exigir_admin()`), no solo ocultando el enlace.
- [x] Validación en el navegador **y** en el servidor.
- [x] Campo trampa («honeypot») contra robots en el formulario de contacto.
- [x] `.htaccess` que impide abrir `includes/`, `sql/` y `herramientas/` desde el navegador (Apache).

## Ejercicios para practicar

1. **Fácil:** añade un servicio nuevo desde phpMyAdmin (tabla `servicios`) y comprueba que aparece solo, con su ficha.
2. **Fácil:** pon el teléfono y el horario en `config.php` y úsalos en el pie y en contacto.
3. **Medio:** añade una tabla `comentarios` y deja que los usuarios con sesión comenten las noticias.
4. **Medio:** crea `area/noticias.php` para que la administración publique noticias desde el portal (con su formulario, validación y CSRF).
5. **Reto:** «He olvidado mi contraseña»: un token aleatorio con caducidad guardado en la base de datos y enviado por correo.

## Llevarte el portal a otro sitio

Si copias **solo** la carpeta `portal`, copia también `assets/bootstrap` y `assets/bootstrap-icons` del curso dentro de `portal/assets/` y cambia en `config.php`:

```php
'ruta_bootstrap' => 'assets/',
```

## Publicarlo en un hosting de verdad

1. Crea la base de datos desde el panel de tu hosting e importa `sql/portal.sql` (quita antes las dos primeras líneas `DROP DATABASE` / `CREATE DATABASE` si el hosting ya te da la base creada, y cambia `USE portal_atalaya` por su nombre).
2. Pon en `config.php` los datos que te da el hosting y `'mostrar_errores' => false`.
3. **Borra las cuentas de prueba** (o cambia sus contraseñas) y quita el recuadro «Cuentas de prueba» de `entrar.php`.
4. Usa HTTPS (casi todos los hostings lo dan gratis con Let's Encrypt).
5. No subas la carpeta `demo/` ni `herramientas/`: no hacen falta.

## La demo estática

GitHub Pages no ejecuta PHP, así que la carpeta `demo/` guarda una copia en HTML de las páginas públicas para poder verlas sin instalar nada. Los formularios no envían nada y no hay área privada.

Si cambias el portal y quieres regenerarla (con MySQL en marcha y la base importada):

```bash
php proyectos/portal/herramientas/generar-demo.php
```

---

Las fotos son de ejemplo y se cargan de [picsum.photos](https://picsum.photos). «Atalaya», sus personas y sus noticias son inventadas.
