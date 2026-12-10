-- =========================================================
-- Tienda online «Hoja y Raíz» · Base de datos de ejemplo
-- Curso Bootstrap 6 · Proyecto PHP + MySQL
--
-- Cómo usarlo: en phpMyAdmin, pestaña «Importar», elige este
-- archivo y pulsa «Importar». O desde la terminal:
--   mysql -u root -p < sql/tienda.sql
--
-- ⚠️ Borra y vuelve a crear la base de datos «tienda_hoja_raiz».
-- =========================================================

-- Los textos van en UTF-8 (tildes, eñes, €)
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS tienda_hoja_raiz;
CREATE DATABASE tienda_hoja_raiz
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tienda_hoja_raiz;

-- ---------------------------------------------------------
-- 1. Categorías del catálogo
-- ---------------------------------------------------------
CREATE TABLE categorias (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre      VARCHAR(80)  NOT NULL,
  slug        VARCHAR(80)  NOT NULL,          -- la parte de la URL: ?cat=interior
  descripcion VARCHAR(255) NOT NULL DEFAULT '',
  icono       VARCHAR(40)  NOT NULL DEFAULT 'bi-flower1',  -- clase de Bootstrap Icons
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_slug (slug)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 2. Productos
--    Los precios van en CÉNTIMOS (enteros): 2490 = 24,90 €.
--    Así nunca hay errores de redondeo con los decimales.
-- ---------------------------------------------------------
CREATE TABLE productos (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  categoria_id      INT UNSIGNED NOT NULL,
  nombre            VARCHAR(120) NOT NULL,
  descripcion       TEXT         NOT NULL,
  precio_cent       INT UNSIGNED NOT NULL,
  precio_antes_cent INT UNSIGNED NULL,           -- precio tachado (rebajas); NULL si no hay
  stock             INT UNSIGNED NOT NULL DEFAULT 0,
  imagen            VARCHAR(255) NOT NULL DEFAULT '',  -- URL o nombre de archivo en uploads/productos/
  destacado         TINYINT(1)   NOT NULL DEFAULT 0,
  activo            TINYINT(1)   NOT NULL DEFAULT 1,   -- 0 = oculto en la tienda
  creado            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_productos_categoria (categoria_id),
  KEY idx_productos_activo (activo, destacado),
  CONSTRAINT fk_productos_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 3. Usuarios (clientes y administradores)
--    La contraseña NUNCA se guarda tal cual: solo su hash
--    (password_hash() de PHP).
-- ---------------------------------------------------------
CREATE TABLE usuarios (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre        VARCHAR(100) NOT NULL,
  email         VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  rol           ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  creado        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. Pedidos y sus líneas
--    Cada línea copia el nombre y el precio del momento de la
--    compra: si mañana cambias el precio, el pedido no cambia.
-- ---------------------------------------------------------
CREATE TABLE pedidos (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id  INT UNSIGNED NOT NULL,
  estado      ENUM('pendiente','pagado','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  nombre      VARCHAR(100) NOT NULL,
  telefono    VARCHAR(20)  NOT NULL,
  direccion   VARCHAR(200) NOT NULL,
  cp          CHAR(5)      NOT NULL,
  ciudad      VARCHAR(80)  NOT NULL,
  notas       VARCHAR(200) NOT NULL DEFAULT '',
  metodo_pago ENUM('tarjeta','transferencia') NOT NULL,
  envio_cent  INT UNSIGNED NOT NULL,
  total_cent  INT UNSIGNED NOT NULL,
  creado      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pedidos_usuario (usuario_id),
  CONSTRAINT fk_pedidos_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB;

CREATE TABLE pedido_lineas (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pedido_id   INT UNSIGNED NOT NULL,
  producto_id INT UNSIGNED NOT NULL,
  nombre      VARCHAR(120) NOT NULL,
  precio_cent INT UNSIGNED NOT NULL,
  cantidad    INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_lineas_pedido (pedido_id),
  KEY idx_lineas_producto (producto_id),
  CONSTRAINT fk_lineas_pedido
    FOREIGN KEY (pedido_id) REFERENCES pedidos (id) ON DELETE CASCADE,
  CONSTRAINT fk_lineas_producto
    FOREIGN KEY (producto_id) REFERENCES productos (id)
) ENGINE=InnoDB;

-- =========================================================
-- DATOS DE EJEMPLO
-- =========================================================

INSERT INTO categorias (id, nombre, slug, descripcion, icono) VALUES
  (1, 'Plantas de interior', 'interior',   'Verdes, agradecidas y listas para tu salón.',        'bi-house-heart'),
  (2, 'Suculentas y cactus', 'suculentas', 'Para quien se olvida de regar (sin culpa).',         'bi-sun'),
  (3, 'Macetas',             'macetas',    'Cerámica, barro y fibra natural para cada planta.',  'bi-cup'),
  (4, 'Cuidados',            'cuidados',   'Sustrato, abono y herramientas para que crezcan.',   'bi-droplet');

INSERT INTO productos (categoria_id, nombre, descripcion, precio_cent, precio_antes_cent, stock, imagen, destacado) VALUES
  (1, 'Monstera deliciosa',  'La reina del salón: hojas enormes con agujeros que salen solos cuando la planta está a gusto. Luz indirecta y riego cuando la tierra esté seca.', 2490, NULL, 12, 'https://picsum.photos/seed/hr-monstera-1/600/600', 1),
  (1, 'Pothos dorado',       'Casi imposible de matar. Cuelga de una estantería o trepa por un tutor. Perfecta para empezar.', 990, 1290, 30, 'https://picsum.photos/seed/hr-pothos-1/600/600', 1),
  (1, 'Pilea peperomioides', 'La «planta del dinero china»: hojas redondas como monedas y retoños que puedes regalar.', 1250, NULL, 8, 'https://picsum.photos/seed/hr-pilea-1/600/600', 0),
  (1, 'Calathea orbifolia',  'Hojas grandes con rayas plateadas que se cierran por la noche. Le encanta la humedad.', 2900, NULL, 4, 'https://picsum.photos/seed/hr-calathea-1/600/600', 0),
  (1, 'Helecho de Boston',   'Frondoso, elegante y seguro para perros y gatos. Agradece un baño de vapor de vez en cuando.', 1400, NULL, 15, 'https://picsum.photos/seed/hr-helecho-1/600/600', 0),
  (1, 'Sansevieria',         'Aguanta poca luz y poco riego, y además purifica el aire. La compañera ideal de oficina.', 1590, NULL, 20, 'https://picsum.photos/seed/hr-sansevieria-1/600/600', 1),
  (2, 'Echeveria elegans',   'Rosetas azuladas como flores de piedra. Sol directo y riego escaso.', 450, NULL, 40, 'https://picsum.photos/seed/hr-echeveria-1/600/600', 0),
  (2, 'Aloe vera',           'Decorativa y útil: el gel de sus hojas calma la piel. Pide mucha luz.', 790, NULL, 25, 'https://picsum.photos/seed/hr-aloe-1/600/600', 1),
  (2, 'Cactus de Navidad',   'Florece en pleno invierno con flores rosas colgantes. Un cactus que no pincha.', 1190, 1490, 6, 'https://picsum.photos/seed/hr-schlumbergera-1/600/600', 0),
  (2, 'Trío de minicactus',  'Tres cactus pequeños en macetas de barro. Un regalo que dura años.', 1500, NULL, 0, 'https://picsum.photos/seed/hr-minicactus-1/600/600', 0),
  (3, 'Maceta de cerámica blanca Ø 17 cm', 'Esmaltada por fuera, con agujero de drenaje y plato a juego.', 1890, NULL, 18, 'https://picsum.photos/seed/hr-maceta-blanca/600/600', 0),
  (3, 'Cesta de yute',       'Cubremacetas de fibra natural con asas. Esconde la maceta de plástico con estilo.', 1290, NULL, 10, 'https://picsum.photos/seed/hr-cesta-yute/600/600', 1),
  (3, 'Maceta de barro Ø 12 cm', 'Barro cocido de toda la vida: transpira y evita que se pudran las raíces.', 350, NULL, 60, 'https://picsum.photos/seed/hr-maceta-barro/600/600', 0),
  (4, 'Sustrato universal 10 L', 'Mezcla con fibra de coco y perlita. Ligera, aireada y sin turba.', 690, NULL, 35, 'https://picsum.photos/seed/hr-sustrato/600/600', 0),
  (4, 'Abono líquido para plantas verdes', 'Un tapón en el agua de riego cada 15 días, de primavera a otoño.', 850, NULL, 22, 'https://picsum.photos/seed/hr-abono/600/600', 0),
  (4, 'Pulverizador de latón', 'Para dar humedad a calatheas y helechos. Bonito hasta guardado.', 1650, 1990, 7, 'https://picsum.photos/seed/hr-pulverizador/600/600', 0);

-- Usuarios de prueba (cámbialos o bórralos en una tienda real):
--   admin@hojayraiz.test   / admin1234    → administrador
--   lucia@ejemplo.test     / cliente1234  → cliente
INSERT INTO usuarios (id, nombre, email, password_hash, rol) VALUES
  (1, 'Administración', 'admin@hojayraiz.test', '$2y$10$LwP1AkXiZ/WVWC6bandbYeZdssHrcTHORYpdVxBetaMbxpsvuTKhC', 'admin'),
  (2, 'Lucía Martín',   'lucia@ejemplo.test',   '$2y$10$uMGejpfKG45j/gB.qhb3eepboeeIwZCpXwBoLAT4tgbfCiJLf/RxS', 'cliente');

-- Un pedido de ejemplo para que «Mis pedidos» y el panel no salgan vacíos
INSERT INTO pedidos (id, usuario_id, estado, nombre, telefono, direccion, cp, ciudad, metodo_pago, envio_cent, total_cent, creado) VALUES
  (1, 2, 'enviado', 'Lucía Martín', '600 123 456', 'Calle del Olmo 12, 3.º B', '28012', 'Madrid', 'tarjeta', 490, 3970, NOW() - INTERVAL 3 DAY);

INSERT INTO pedido_lineas (pedido_id, producto_id, nombre, precio_cent, cantidad) VALUES
  (1, 1, 'Monstera deliciosa', 2490, 1),
  (1, 2, 'Pothos dorado',       990, 1);
