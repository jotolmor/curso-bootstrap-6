# 🌿 Tienda online «Hoja y Raíz» (Bootstrap 6 + PHP + MySQL)

Proyecto del **Curso Bootstrap 6**: una tienda online de plantas completa y funcionando. Es la continuación del [Proyecto práctico 5](https://jotolmor.github.io/curso-bootstrap-6/practica-5-tienda.html), pero ahora con un **servidor de verdad**: los productos salen de una base de datos, el carrito vive en la sesión, los clientes tienen cuenta y hay un panel para administrar la tienda.

👀 **[Ver la vista previa estática](https://jotolmor.github.io/curso-bootstrap-6/proyectos/tienda-online/demo/)** (cuando esté publicada en GitHub Pages): así se ve, sin instalar nada. Los botones no hacen nada porque GitHub Pages no ejecuta PHP; para eso, sigue los pasos de abajo.

## Qué hace

**Para el cliente**

- Portada con categorías y productos destacados.
- Catálogo con **filtro por categoría, buscador, orden** (precio, nombre, novedades) y **paginación**.
- Ficha de producto con stock, rebajas y productos relacionados.
- **Carrito** en la sesión: añadir, cambiar cantidades, quitar y vaciar. Envío gratis desde 40 €.
- **Registro y entrada** con contraseña cifrada (`password_hash`).
- **Tramitar pedido** con datos de envío y **pago simulado** (no se cobra nada ni se piden tarjetas).
- «Mis pedidos» y el detalle de cada pedido.

**Para la administración** (`admin/`)

- Resumen: ventas, pedidos por enviar, clientes y productos con poco stock.
- Productos: crear, editar, **subir foto**, ocultar y borrar.
- Pedidos: filtrar por estado y cambiarlo (cancelar devuelve el stock).

## Lo que vas a aprender

| Tema | Dónde mirarlo |
| --- | --- |
| Conexión a MySQL con **PDO** | `inc/db.php` |
| **Consultas preparadas** (`?`) contra la inyección SQL | todas las páginas |
| Escapar la salida con `htmlspecialchars` contra el XSS | `e()` en `inc/funciones.php` |
| **Sesiones**: carrito y usuario | `inc/funciones.php` |
| Contraseñas con `password_hash` y `password_verify` | `registro.php`, `login.php` |
| Tokens **CSRF** en todos los formularios POST | `csrf_campo()` y `csrf_comprobar()` |
| Patrón POST → redirección → GET | `carrito.php` |
| **Transacciones** y `SELECT … FOR UPDATE` para no vender stock que no hay | `checkout.php` |
| Comprobar que cada pedido es de quien lo mira (IDOR) | `pedido.php` |
| Subida de archivos segura (tipo real, tamaño, nombre aleatorio) | `admin/producto.php` |
| Precios en **céntimos** (enteros) para no tener errores de redondeo | `sql/tienda.sql` |
| Paginación, filtros y orden con lista blanca | `catalogo.php` |
| Bootstrap 6: navbar con *drawer*, `menu`, tarjetas, tablas, formularios con `form-field`, alertas, migas, paginación, modo oscuro | `inc/cabecera.php` y todas las vistas |

## Instalación paso a paso (con XAMPP)

Necesitas **PHP 8.1 o superior** y **MySQL o MariaDB**. XAMPP trae las dos cosas y funciona igual en Windows, macOS y Linux.

1. **Instala XAMPP** desde [apachefriends.org](https://www.apachefriends.org/es/) y ábrelo.
2. En el panel de XAMPP, pulsa **Start** en **Apache** y en **MySQL**. Las dos filas se ponen en verde.
3. **Copia el curso entero** dentro de la carpeta `htdocs` de XAMPP:
   - Windows: `C:\xampp\htdocs\curso-bootstrap-6\`
   - macOS: `/Applications/XAMPP/htdocs/curso-bootstrap-6/`
   - Linux: `/opt/lampp/htdocs/curso-bootstrap-6/`

   Copia el curso **entero** (no solo esta carpeta): la tienda usa el Bootstrap que el curso tiene en `assets/`.
4. **Crea la base de datos**: abre [http://localhost/phpmyadmin](http://localhost/phpmyadmin), ve a la pestaña **Importar**, elige el archivo `proyectos/tienda-online/sql/tienda.sql` y pulsa **Importar**. Se crea la base de datos `tienda_hoja_raiz` con 4 categorías, 16 productos, 2 usuarios y un pedido de ejemplo.
5. **Abre la tienda**: [http://localhost/curso-bootstrap-6/proyectos/tienda-online/](http://localhost/curso-bootstrap-6/proyectos/tienda-online/)

¡Listo! Entra con una de estas cuentas de prueba:

| Quién | Email | Contraseña |
| --- | --- | --- |
| Cliente | `lucia@ejemplo.test` | `cliente1234` |
| Administración | `admin@hojayraiz.test` | `admin1234` |

El panel está en **Tu cuenta → Panel de administración** o directamente en `…/tienda-online/admin/`.

### Si algo no va

- **«No puedo conectar con la base de datos»**: MySQL no está en marcha (botón Start en XAMPP), no has importado `sql/tienda.sql`, o tu MySQL tiene contraseña. En ese caso, ponla en `DB_CLAVE` dentro de `config.php`.
- **La página sale sin estilos**: has copiado solo la carpeta de la tienda. Copia el curso entero, o copia la carpeta `assets/` del curso y cambia `RUTA_ASSETS_CURSO` en `config.php`.
- **No se ven las fotos de ejemplo**: vienen de `picsum.photos`, así que necesitas conexión a internet. Las que subas desde el panel se guardan en `uploads/productos/`.
- **Al subir una foto dice que no puede guardarla**: en macOS y Linux, da permiso de escritura a `uploads/productos/` (por ejemplo, `chmod 775 uploads/productos`).
- **Quiero empezar de cero**: vuelve a importar `sql/tienda.sql`. Borra la base de datos y la crea otra vez con los datos de ejemplo.

### Sin XAMPP (para quien ya usa la terminal)

```bash
mysql -u root -p < proyectos/tienda-online/sql/tienda.sql
php -S localhost:8000 -t .          # desde la carpeta raíz del curso
# y abre http://localhost:8000/proyectos/tienda-online/
```

## Estructura

```
tienda-online/
├── config.php            ← CAMBIA AQUÍ los datos de MySQL, el envío y la ruta de Bootstrap
├── index.php             Portada
├── catalogo.php          Catálogo con filtros, búsqueda y páginas
├── producto.php          Ficha de producto
├── carrito.php           Carrito (en la sesión)
├── checkout.php          Tramitar pedido (pago simulado, transacción)
├── cuenta.php            Mis pedidos
├── pedido.php            Detalle de un pedido
├── login.php · registro.php · salir.php
├── admin/
│   ├── index.php         Resumen
│   ├── productos.php     Lista, ocultar y borrar
│   ├── producto.php      Crear y editar (con subida de foto)
│   └── pedidos.php       Pedidos y estados
├── inc/                  Piezas comunes: conexión, funciones, cabecera, pie…
├── assets/               CSS y JS propios de la tienda (muy poquito)
├── uploads/productos/    Fotos subidas desde el panel
├── sql/tienda.sql        Base de datos con datos de ejemplo
└── demo/                 Vista previa estática (HTML generado a partir de la tienda)
```

## Antes de usarla en un servidor de verdad

Es un proyecto para aprender. Si quieres convertirla en una tienda real:

- Pon `MODO_DESARROLLO` a `false` en `config.php` y usa **HTTPS**.
- Crea un **usuario de MySQL solo para la tienda** (no uses `root`) y ponle contraseña.
- **Borra las cuentas de prueba** o cámbiales la contraseña.
- Cambia el pago simulado por una **pasarela de pago** (Redsys, Stripe, PayPal…). La tarjeta nunca debe pasar por tu servidor: la pasarela te avisa cuando el pago se ha hecho y entonces marcas el pedido como pagado.
- Añade lo que pide la ley: aviso legal, política de privacidad, condiciones de compra, derecho de desistimiento y cookies.
- Saca `config.php`, `inc/` y `sql/` fuera de la carpeta pública, o al menos comprueba que el servidor no los sirve (aquí llevan un `.htaccess` que lo impide en Apache).

## Ideas para ampliarla

- Recuperar la contraseña por email.
- Favoritos y opiniones de los clientes.
- Varias fotos por producto (una tabla `producto_fotos`) con una galería en la ficha.
- Cupones de descuento.
- Un email de confirmación al hacer el pedido (con PHPMailer).
- Una API en JSON para añadir al carrito sin recargar la página (`fetch`).

---

Código bajo licencia [MIT](../../LICENSE-CODE), como el resto de ejemplos del curso. Las fotos de muestra son de [Lorem Picsum](https://picsum.photos).
