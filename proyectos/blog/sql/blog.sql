-- =========================================================
--  Blog con Bootstrap 6 + PHP + MySQL
--  Esquema y datos de ejemplo.
--
--  Cómo usarlo: en phpMyAdmin, pestaña "Importar", elige este
--  archivo y pulsa "Continuar". Crea la base de datos
--  blog_bootstrap con todo dentro.
--
--  ¡OJO! Si la base de datos ya existe, la BORRA y la crea de nuevo.
-- =========================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS blog_bootstrap;
CREATE DATABASE blog_bootstrap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_bootstrap;

-- ---------------------------------------------------------
--  Tablas
-- ---------------------------------------------------------

-- Personas que pueden entrar en el panel
CREATE TABLE usuarios (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(60)  NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL,             -- nunca la contraseña tal cual: su hash
  creado     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(60)  NOT NULL,
  slug        VARCHAR(80)  NOT NULL UNIQUE,       -- el nombre en la dirección: "diseno-web"
  descripcion VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE posts (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NULL,
  autor_id     INT UNSIGNED NOT NULL,
  titulo       VARCHAR(160) NOT NULL,
  slug         VARCHAR(180) NOT NULL UNIQUE,
  resumen      VARCHAR(300) NOT NULL DEFAULT '',
  contenido    MEDIUMTEXT   NOT NULL,
  imagen       VARCHAR(255) NOT NULL DEFAULT '',
  estado       ENUM('borrador', 'publicado') NOT NULL DEFAULT 'borrador',
  publicado_en DATETIME     NULL,
  creado       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_posts_portada (estado, publicado_en),
  -- Si se borra una categoría, sus entradas se quedan "sin categoría"
  CONSTRAINT fk_posts_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id) ON DELETE SET NULL,
  -- No se puede borrar a un usuario que tenga entradas
  CONSTRAINT fk_posts_autor FOREIGN KEY (autor_id) REFERENCES usuarios (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE comentarios (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id   INT UNSIGNED NOT NULL,
  nombre    VARCHAR(60)  NOT NULL,
  email     VARCHAR(120) NOT NULL,
  contenido TEXT         NOT NULL,
  aprobado  TINYINT(1)   NOT NULL DEFAULT 0,       -- 0 = pendiente de moderar, 1 = publicado
  creado    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comentarios_post (post_id, aprobado),
  -- Si se borra una entrada, se borran sus comentarios
  CONSTRAINT fk_comentarios_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
--  Datos de ejemplo
-- ---------------------------------------------------------

-- Usuario del panel:  admin@blog.local  /  cambiame123
-- (¡Cámbiala nada más entrar, desde "Mi cuenta"!)
INSERT INTO usuarios (id, nombre, email, clave_hash) VALUES
(1, 'Laura Méndez', 'admin@blog.local', '$2y$10$qJ6FMoSdqSGT2yguwiD1OezQmiSMIj0F9.DrDr6ApZR7jDH3NBq2q');

INSERT INTO categorias (id, nombre, slug, descripcion) VALUES
(1, 'Bootstrap', 'bootstrap', 'Componentes, utilidades y trucos de Bootstrap 6.'),
(2, 'PHP', 'php', 'El lenguaje que genera las páginas en el servidor.'),
(3, 'Bases de datos', 'bases-de-datos', 'MySQL, SQL y cómo guardar la información sin perderla.'),
(4, 'Diseño web', 'diseno-web', 'Color, tipografía y accesibilidad para que tu web se lea y se use bien.');

INSERT INTO posts (id, categoria_id, autor_id, titulo, slug, resumen, contenido, imagen, estado, publicado_en) VALUES
(1, 1, 1,
 'Bootstrap 6: lo que cambia y por qué te va a gustar',
 'bootstrap-6-lo-que-cambia',
 'Clases de color con theme-*, prefijos responsive como md:col-6, diálogos nativos y JavaScript en módulos. Un repaso rápido a lo nuevo.',
 'Bootstrap 6 es la versión más distinta desde hace años. No te asustes: lo que ya sabes sigue sirviendo, pero hay cuatro ideas nuevas que conviene tener claras.

## 1. El color va aparte

Antes escribías `btn btn-primary`. Ahora el aspecto y el color son dos clases distintas: `btn-solid theme-primary`. Lo mismo para alertas, insignias y tarjetas. Así cambias el color de cualquier componente sin aprender una clase nueva.

## 2. Responsive con prefijos

En lugar de `col-md-6` se escribe `md:col-6`. Se lee como "a partir del tamaño md, ocupa 6 columnas". Funciona igual con utilidades: `lg:d-none`, `sm:row-cols-2`.

## 3. Componentes sobre HTML nativo

Los modales y menús laterales usan la etiqueta `<dialog>` del navegador. Eso trae gratis el foco atrapado, la tecla Escape y el fondo oscuro.

## 4. JavaScript en módulos

El archivo de Bootstrap se carga con `type="module"` y puedes importar solo lo que uses:

- `import { Tooltip } from ''./bootstrap.bundle.min.js''`
- Los atributos `data-bs-*` siguen funcionando sin escribir nada.

Este mismo blog está hecho con todo esto. Abre el código y búscalo.',
 'https://picsum.photos/seed/blog-bootstrap6/800/500', 'publicado', '2026-12-08 09:00:00'),

(2, 2, 1,
 'PHP desde cero: tu primera página dinámica',
 'php-desde-cero-primera-pagina',
 'Qué hace PHP, cómo se mezcla con el HTML y por qué necesitas un servidor como XAMPP para verlo funcionar.',
 'Una página HTML es siempre igual: lo que escribes es lo que se ve. Una página PHP, en cambio, se **construye en el servidor** cada vez que alguien la pide.

## Cómo se ve un archivo PHP

Es HTML normal con trocitos de PHP entre `<?php` y `?>`. Por ejemplo, `<?= date(''Y'') ?>` escribe el año actual. El navegador nunca ve el código PHP: solo recibe el HTML que sale.

## Por qué necesitas XAMPP

Si abres un `.php` con doble clic, el navegador te enseña el código tal cual. Hace falta un servidor que lo ejecute. XAMPP instala en tu ordenador Apache (el servidor web), PHP y MySQL de una vez.

## Tres reglas que te ahorran disgustos

- Escapa siempre lo que pintas con `htmlspecialchars`.
- Nunca pegues datos del usuario dentro de una consulta SQL.
- Activa los errores mientras aprendes y desactívalos en producción.

En este blog las tres están aplicadas. Busca la función `e()` en `inc/funciones.php`.',
 'https://picsum.photos/seed/blog-php/800/500', 'publicado', '2026-12-05 10:30:00'),

(3, 3, 1,
 'Consultas preparadas con PDO: adiós a la inyección SQL',
 'consultas-preparadas-pdo',
 'La forma correcta de hablar con MySQL desde PHP, explicada con ejemplos del propio blog.',
 'La inyección SQL es uno de los fallos de seguridad más antiguos y más comunes. Ocurre cuando el texto que escribe una persona acaba **dentro** de la consulta SQL y la cambia.

## El error clásico

Si haces `"SELECT * FROM posts WHERE slug = ''$slug''"` y alguien escribe una comilla en la dirección, puede reescribir tu consulta.

## La solución: marcadores

Con PDO escribes la consulta con un hueco, `WHERE slug = :slug`, y le pasas el dato aparte. MySQL recibe por un lado la orden y por otro el dato, y nunca los confunde.

- `prepare()` prepara la consulta con sus huecos.
- `execute([''slug'' => $slug])` la ejecuta con los datos.
- `fetch()` o `fetchAll()` recogen las filas.

En este proyecto todo pasa por la función `consulta()` de `inc/db.php`, que hace exactamente eso.',
 'https://picsum.photos/seed/blog-pdo/800/500', 'publicado', '2026-12-02 18:15:00'),

(4, 4, 1,
 'Contraste de color: que todo el mundo pueda leerte',
 'contraste-de-color',
 'Por qué un gris clarito sobre blanco es mala idea y cómo comprobar el contraste en dos minutos.',
 'Un texto que no se lee bien es un texto que no existe. El contraste entre letra y fondo es la primera regla de la accesibilidad.

## La cifra mágica: 4,5 a 1

Las pautas WCAG piden un contraste mínimo de 4,5:1 para el texto normal y 3:1 para el texto grande. Las herramientas del navegador te lo dicen al inspeccionar un elemento.

## Bootstrap te ayuda

Las clases `fg-2` y `fg-3` dan grises pensados para cumplirlo en tema claro y oscuro. Si cambias el color de marca, como en este blog, revisa que los botones sigan llegando al mínimo.

- Comprueba el tema claro y el oscuro.
- No transmitas información solo con color.
- Los enlaces deben distinguirse del texto que los rodea.',
 'https://picsum.photos/seed/blog-contraste/800/500', 'publicado', '2026-11-28 12:00:00'),

(5, 1, 1,
 'Tarjetas que enlazan enteras con stretched-link',
 'tarjetas-stretched-link',
 'Un truco de una sola clase para que toda la tarjeta sea clicable sin anidar enlaces.',
 'En la portada de este blog puedes pulsar en cualquier parte de una tarjeta y te lleva a la entrada. No hay un enlace gigante envolviendo todo: hay una clase.

## Cómo funciona

`stretched-link` añade al enlace un pseudo-elemento que se estira hasta ocupar su contenedor con posición relativa. La tarjeta ya lo es, así que todo el área queda cubierta.

## Cuidado con los otros enlaces

Si dentro de la tarjeta hay otro enlace, como la insignia de la categoría, quedará tapado. Súbelo de capa con `position-relative z-2` y vuelve a funcionar.',
 'https://picsum.photos/seed/blog-tarjetas/800/500', 'publicado', '2026-11-24 08:45:00'),

(6, 2, 1,
 'Sesiones y contraseñas en PHP sin meter la pata',
 'sesiones-y-contrasenas-php',
 'password_hash, password_verify y session_regenerate_id: las tres funciones que protegen el panel de este blog.',
 'El panel de administración de este blog tiene usuario y contraseña. Guardarla bien es más fácil de lo que parece.

## Nunca guardes la contraseña

Se guarda su **hash**, una huella que no se puede deshacer. PHP lo hace por ti con `password_hash()`, y para comprobarla al entrar usas `password_verify()`.

## La sesión

Cuando la contraseña es correcta, guardamos el usuario en `$_SESSION` y llamamos a `session_regenerate_id(true)` para cambiar el identificador de la sesión. Así nadie puede reutilizar uno antiguo.

## Formularios protegidos

Cada formulario del panel lleva un código secreto (token CSRF). Si una web ajena intenta enviar el formulario por ti, el código no coincide y se rechaza.',
 'https://picsum.photos/seed/blog-sesiones/800/500', 'publicado', '2026-11-20 17:00:00'),

(7, 3, 1,
 'Diseñar tablas: claves, relaciones y borrados en cascada',
 'disenar-tablas-relaciones',
 'Cómo se relacionan entradas, categorías y comentarios en este blog, y qué pasa cuando borras algo.',
 'Abre `sql/blog.sql` y verás cuatro tablas: usuarios, categorías, entradas y comentarios. Se unen con **claves foráneas**.

## Qué pasa al borrar

- Si borras una entrada, sus comentarios se van con ella (`ON DELETE CASCADE`).
- Si borras una categoría, sus entradas se quedan sin categoría (`ON DELETE SET NULL`).
- No puedes borrar a un usuario que haya escrito entradas (`ON DELETE RESTRICT`).

## El slug

Cada entrada tiene un `slug` único, como `disenar-tablas-relaciones`. Es lo que aparece en la dirección y se crea solo a partir del título.',
 'https://picsum.photos/seed/blog-tablas/800/500', 'publicado', '2026-11-15 11:20:00'),

(8, 4, 1,
 'Tipografía para leer en pantalla',
 'tipografia-para-leer',
 'Tamaño, interlineado y ancho de línea: tres ajustes que cambian por completo cómo se lee un artículo.',
 'Fíjate en el texto de esta entrada: no ocupa todo el ancho, tiene bastante espacio entre líneas y la letra es algo más grande de lo normal. No es casualidad.

## Ancho de línea

Entre 60 y 75 caracteres por línea es lo más cómodo. En CSS se consigue con `max-width: 70ch`.

## Interlineado

Para textos largos, un `line-height` de 1,6 a 1,8 deja respirar al ojo.

## Contraste de familias

Títulos con una letra con serifa y texto con la del sistema: se distinguen de un vistazo y la página carga rápido.',
 'https://picsum.photos/seed/blog-tipografia/800/500', 'publicado', '2026-11-10 09:10:00'),

(9, 1, 1,
 'Borrador: formularios con validación en Bootstrap 6',
 'borrador-formularios-validacion',
 'Una entrada a medio escribir. No sale en el blog hasta que la publiques desde el panel.',
 'Esta entrada es un borrador. Ábrela en el panel, termínala y cambia su estado a "Publicado" para que aparezca en la portada.',
 'https://picsum.photos/seed/blog-formularios/800/500', 'borrador', NULL);

INSERT INTO comentarios (post_id, nombre, email, contenido, aprobado, creado) VALUES
(1, 'Marta Ruiz', 'marta@example.com', 'Lo de separar el color en theme-* me ha costado al principio, pero ahora no vuelvo atrás. ¡Gracias por el resumen!', 1, '2026-12-08 11:02:00'),
(1, 'Carlos P.', 'carlos@example.com', '¿El JavaScript funciona también si abro el HTML con doble clic? Lo del módulo me tiene confundido.', 1, '2026-12-08 13:40:00'),
(1, 'Laura Méndez', 'admin@blog.local', 'Carlos: sí, pero algunos navegadores bloquean los módulos en file://. Con XAMPP o la extensión Live Server no hay problema.', 1, '2026-12-08 14:05:00'),
(2, 'Iván', 'ivan@example.com', 'Me ha venido genial para entender por qué mi .php se veía como texto. ¡Me faltaba XAMPP!', 1, '2026-12-06 08:30:00'),
(3, 'Nuria G.', 'nuria@example.com', 'Muy claro. ¿Podrías hacer otra sobre transacciones?', 1, '2026-12-03 19:00:00'),
(3, 'Visitante', 'spam@example.com', 'Compra seguidores baratos aquí...', 0, '2026-12-04 03:12:00'),
(6, 'Pablo', 'pablo@example.com', 'No conocía session_regenerate_id. Lo añado ya a mi proyecto.', 0, '2026-12-09 21:45:00');
