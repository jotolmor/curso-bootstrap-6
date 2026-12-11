-- =============================================================
-- PORTAL ATALAYA · Base de datos de ejemplo
-- Importa este archivo en phpMyAdmin (pestaña "Importar") o con:
--   mysql -u root < sql/portal.sql
-- Crea la base de datos, las tablas y unos datos para empezar.
-- ¡Ojo! Si ya existía "portal_atalaya", la BORRA y la crea de nuevo.
-- =============================================================

-- El archivo está en UTF-8: que MySQL lo lea así (si no, salen "DiseÃ±o").
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS portal_atalaya;
CREATE DATABASE portal_atalaya
  CHARACTER SET utf8mb4          -- utf8mb4: acentos, ñ y emojis
  COLLATE utf8mb4_unicode_ci;    -- comparaciones sin distinguir mayúsculas

USE portal_atalaya;

-- -------------------------------------------------------------
-- USUARIOS: quien se registra en el portal.
-- La contraseña NUNCA se guarda tal cual: solo su "hash"
-- (password_hash() en PHP). Ni siquiera tú puedes leerla.
-- -------------------------------------------------------------
CREATE TABLE usuarios (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre        VARCHAR(80)  NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,      -- no puede haber dos iguales
  password_hash VARCHAR(255) NOT NULL,
  rol           ENUM('usuario', 'admin') NOT NULL DEFAULT 'usuario',
  creado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- SERVICIOS que ofrece la empresa.
-- slug = el nombre "bonito" que va en la dirección: servicio.php?slug=diseno-web
-- -------------------------------------------------------------
CREATE TABLE servicios (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug         VARCHAR(80)  NOT NULL UNIQUE,
  titulo       VARCHAR(120) NOT NULL,
  icono        VARCHAR(40)  NOT NULL,              -- nombre de Bootstrap Icons, sin "bi-"
  resumen      VARCHAR(255) NOT NULL,
  contenido    TEXT         NOT NULL,              -- párrafos separados por una línea en blanco
  precio_desde DECIMAL(8,2) NULL,                  -- NULL = "a consultar"
  orden        TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- NOTICIAS (el blog del portal) y sus CATEGORÍAS.
-- -------------------------------------------------------------
CREATE TABLE categorias (
  id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug   VARCHAR(60) NOT NULL UNIQUE,
  nombre VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE noticias (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NOT NULL,
  slug         VARCHAR(120) NOT NULL UNIQUE,
  titulo       VARCHAR(160) NOT NULL,
  resumen      VARCHAR(300) NOT NULL,
  contenido    TEXT         NOT NULL,
  imagen       VARCHAR(60)  NOT NULL,              -- "semilla" de la foto de ejemplo
  autor        VARCHAR(80)  NOT NULL,
  publicada_en DATETIME     NOT NULL,
  INDEX (publicada_en),
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- MENSAJES que llegan desde el formulario de contacto.
-- usuario_id se rellena si quien escribe había iniciado sesión.
-- -------------------------------------------------------------
CREATE TABLE mensajes (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id  INT UNSIGNED NULL,
  servicio_id INT UNSIGNED NULL,
  nombre      VARCHAR(80)  NOT NULL,
  email       VARCHAR(190) NOT NULL,
  asunto      VARCHAR(150) NOT NULL,
  mensaje     TEXT         NOT NULL,
  leido       TINYINT(1)   NOT NULL DEFAULT 0,
  creado_en   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)  ON DELETE SET NULL,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- =============================================================
-- DATOS DE EJEMPLO
-- =============================================================

-- Dos cuentas para probar (cámbialas o bórralas antes de publicar):
--   admin@example.com / Admin1234  → rol admin (ve los mensajes)
--   ana@example.com   / Demo1234   → rol usuario
INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
('Administración', 'admin@example.com', '$2y$10$Ui1jCNNdKQz56N0IdYA5Regb/P6029o8SS5JpToPNvnoifTc5nssO', 'admin'),
('Ana Pérez',      'ana@example.com',   '$2y$10$njidSBiWFhPbwodLIYelnOyh/4X9/y7559Iv/8EfrtjG0iFQYyNgK', 'usuario');

INSERT INTO servicios (slug, titulo, icono, resumen, contenido, precio_desde, orden) VALUES
('diseno-web', 'Diseño web', 'window-sidebar',
 'Webs rápidas, claras y que se ven bien en el móvil. Hechas con Bootstrap y sin plantillas de relleno.',
 'Empezamos por lo que necesitas contar y a quién. Con eso hacemos un boceto, lo revisamos contigo y solo entonces lo construimos.\n\nUsamos Bootstrap porque es rápido, accesible y cualquier otra persona podrá mantener tu web el día de mañana.\n\nIncluye: hasta 6 páginas, formulario de contacto, textos revisados, optimización de imágenes y una sesión para enseñarte a editarla.',
 650.00, 1),
('tienda-online', 'Tienda online', 'bag-check',
 'Catálogo, carrito y pago con tarjeta. Pensada para que vender por internet no sea un segundo trabajo.',
 'Montamos tu tienda con el catálogo inicial, los métodos de pago y los gastos de envío ya configurados.\n\nTe dejamos todo listo para que añadas productos tú solo, y revisamos contigo los primeros pedidos.\n\nIncluye: hasta 50 productos cargados, pasarela de pago, avisos por correo y textos legales básicos.',
 1200.00, 2),
('seo-analitica', 'SEO y analítica', 'graph-up-arrow',
 'Que te encuentren en Google y saber qué funciona. Informes que se entienden, sin jerga.',
 'Revisamos tu web página a página: títulos, velocidad, enlaces rotos y lo que buscan tus clientes.\n\nCada mes recibes un informe de una página con tres cifras clave y tres cosas que mejorar.',
 180.00, 3),
('mantenimiento', 'Mantenimiento', 'tools',
 'Copias de seguridad, actualizaciones y alguien al otro lado cuando algo falla.',
 'Actualizamos tu web y tus plugins cada semana, hacemos copias de seguridad diarias y vigilamos que no se caiga.\n\nSi algo se rompe, lo arreglamos en menos de 24 horas laborables.',
 45.00, 4),
('formacion', 'Formación', 'mortarboard',
 'Talleres prácticos para que tu equipo pierda el miedo a la web: Bootstrap, WordPress y redes.',
 'Talleres de 4 a 12 horas, en tu oficina o en línea, con ejercicios sobre vuestra propia web.\n\nAl terminar os quedáis con los materiales y un mes de dudas por correo.',
 NULL, 5),
('ciberseguridad', 'Ciberseguridad básica', 'shield-lock',
 'Contraseñas, copias y correos trampa: lo básico para que un descuido no te cueste un disgusto.',
 'Revisamos cómo guardáis las contraseñas, si las copias de seguridad funcionan de verdad y qué ve un atacante de vuestra web.\n\nTe entregamos una lista corta de cambios, ordenados de más a menos urgente.',
 300.00, 6);

INSERT INTO categorias (slug, nombre) VALUES
('empresa',  'Empresa'),
('consejos', 'Consejos'),
('casos',    'Casos de éxito'),
('formacion','Formación');

INSERT INTO noticias (categoria_id, slug, titulo, resumen, contenido, imagen, autor, publicada_en) VALUES
(1, 'abrimos-oficina-en-el-centro', 'Abrimos oficina en el centro',
 'Desde este mes nos encontrarás en la calle Mayor. Ven a tomar un café y cuéntanos tu proyecto.',
 'Después de tres años trabajando en remoto, por fin tenemos un sitio donde recibirte.\n\nLa oficina está en la calle Mayor, 21, primera planta. Abrimos de lunes a viernes de 9:00 a 14:00, y por la tarde con cita previa.\n\nSi tienes un proyecto en mente, ven sin compromiso. El café corre de nuestra cuenta.',
 'oficina', 'Lucía Martín', '2026-11-28 09:00:00'),
(2, 'cinco-errores-web-pyme', 'Cinco errores que vemos en casi todas las webs de pymes',
 'Teléfonos que no se pueden pulsar, fotos de 5 MB y formularios que nadie lee. Y cómo arreglarlos en una tarde.',
 '1. El teléfono es una imagen. En el móvil no se puede pulsar para llamar. Usa un enlace tel:.\n\n2. Fotos enormes. Una foto de la cámara pesa 5 MB; en la web basta con 200 KB.\n\n3. El formulario pide demasiado. Nombre, correo y mensaje. Lo demás, después.\n\n4. No hay precios orientativos. Un "desde" ahorra muchas llamadas.\n\n5. Nadie ha mirado la web en un móvil. Hazlo hoy, con datos y no con wifi.',
 'errores', 'Marcos Gil', '2026-11-20 10:30:00'),
(3, 'panaderia-la-espiga-vende-online', 'La panadería La Espiga ya vende por internet',
 'Cómo una panadería de barrio pasó de los encargos por teléfono a recibir pedidos en su web.',
 'La Espiga llevaba años apuntando encargos en una libreta. Ahora sus clientes reservan el pan en la web y lo recogen en tienda.\n\nEn dos meses, el 40 % de los encargos de tartas ya llegan por internet, y el teléfono suena la mitad.\n\nLa clave fue empezar pequeño: solo tartas y pan por encargo, sin envíos a domicilio.',
 'panaderia', 'Lucía Martín', '2026-11-12 08:15:00'),
(4, 'taller-bootstrap-6', 'Taller gratuito: tu primera página con Bootstrap 6',
 'Dos horas, en línea y sin experiencia previa. Al terminar tendrás una página publicada.',
 'Vamos a montar juntos una página de presentación con Bootstrap 6: cabecera, servicios, galería y contacto.\n\nSolo necesitas un ordenador, un editor de código (recomendamos VS Code) y ganas.\n\nLas plazas son limitadas. Escríbenos desde la página de contacto para reservar la tuya.',
 'taller', 'Marcos Gil', '2026-11-05 17:00:00'),
(2, 'copias-de-seguridad-regla-3-2-1', 'Copias de seguridad: la regla 3-2-1 explicada fácil',
 'Tres copias, en dos soportes distintos y una fuera de la oficina. Así de simple, así de importante.',
 'Tres copias de tus datos: el original y dos más.\n\nEn dos soportes distintos: por ejemplo, el ordenador y un disco externo.\n\nY una de ellas fuera de la oficina: en la nube o en casa. Si hay un incendio o un robo, esa copia te salva.',
 'copias', 'Sara López', '2026-10-29 12:00:00'),
(1, 'cumplimos-tres-anos', 'Cumplimos tres años',
 'Más de 80 proyectos, 40 clientes y muchas lecciones aprendidas. Gracias por confiar en nosotros.',
 'Empezamos en 2023 en una mesa de cocina. Hoy somos cinco personas y una oficina con ventanas.\n\nGracias a cada cliente que nos ha confiado su web, y a quien nos ha dicho lo que no le gustaba: de ahí hemos aprendido lo más importante.',
 'aniversario', 'Lucía Martín', '2026-10-15 09:00:00'),
(3, 'inmobiliaria-buscador-propio', 'Una inmobiliaria con buscador propio',
 'Filtros por precio, zona y habitaciones conectados a su base de datos, sin depender de portales externos.',
 'Inmobiliaria Horizonte publicaba sus pisos solo en portales externos y pagaba por cada anuncio.\n\nLe hicimos un buscador propio con PHP y MySQL. Ahora sus anuncios salen primero en su web, y los portales son un extra.',
 'inmobiliaria', 'Sara López', '2026-10-02 11:00:00'),
(2, 'contrasenas-seguras-sin-volverse-loco', 'Contraseñas seguras sin volverse loco',
 'Un gestor de contraseñas y la verificación en dos pasos resuelven el 90 % de los problemas.',
 'No intentes recordar cien contraseñas: usa un gestor de contraseñas y que él las invente por ti.\n\nActiva la verificación en dos pasos en el correo y en el banco. Es lo que más protege con menos esfuerzo.',
 'contrasenas', 'Marcos Gil', '2026-09-18 16:45:00'),
(4, 'curso-wordpress-para-equipos', 'Nuevo curso de WordPress para equipos',
 'Para que tu equipo publique noticias y cambie textos sin llamar al informático.',
 'Un curso de 8 horas repartidas en cuatro mañanas, sobre vuestra propia web.\n\nAprenderéis a publicar entradas, cambiar textos e imágenes y a no romper nada por el camino.',
 'wordpress', 'Sara López', '2026-09-03 10:00:00');

INSERT INTO mensajes (usuario_id, servicio_id, nombre, email, asunto, mensaje, leido, creado_en) VALUES
(2, 1, 'Ana Pérez', 'ana@example.com', 'Presupuesto para una web',
 'Hola, tengo una academia de idiomas y necesito una web sencilla con horarios y precios. ¿Me podéis pasar presupuesto?',
 0, '2026-12-01 18:20:00'),
(NULL, 6, 'Pedro Ruiz', 'pedro@example.com', 'Revisión de seguridad',
 'Nos han suplantado el correo un par de veces. ¿Hacéis revisiones para empresas de 10 personas?',
 1, '2026-11-25 11:05:00');
