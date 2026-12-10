-- =========================================================
--  Llave Azul · Inmobiliaria de ejemplo del curso Bootstrap 6
--  Base de datos MySQL / MariaDB
--
--  Cómo usarlo: abre phpMyAdmin, pestaña «Importar», elige
--  este archivo y pulsa «Importar». Crea la base de datos
--  «inmobiliaria», sus 5 tablas y datos de ejemplo.
--
--  ¡Ojo! Si la base de datos ya existe, la BORRA y la crea
--  de nuevo (así puedes volver a empezar cuando quieras).
-- =========================================================

-- Que los acentos y las eñes lleguen bien a la base de datos
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS inmobiliaria;
CREATE DATABASE inmobiliaria
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE inmobiliaria;

-- ---------------------------------------------------------
-- 1. Zonas de la ciudad (para el filtro «Zona»)
-- ---------------------------------------------------------
CREATE TABLE zonas (
  id     SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 2. Inmuebles: la tabla principal
--    El precio va en euros, sin decimales (en alquiler, €/mes).
-- ---------------------------------------------------------
CREATE TABLE inmuebles (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  referencia     VARCHAR(20)  NOT NULL UNIQUE,
  titulo         VARCHAR(150) NOT NULL,
  descripcion    TEXT         NOT NULL,
  operacion      ENUM('venta','alquiler') NOT NULL,
  tipo           ENUM('piso','atico','casa','chalet','estudio','local','oficina') NOT NULL,
  zona_id        SMALLINT UNSIGNED NOT NULL,
  direccion      VARCHAR(150) NOT NULL,
  precio         INT UNSIGNED NOT NULL,
  superficie     SMALLINT UNSIGNED NOT NULL,         -- m² construidos
  habitaciones   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  banos          TINYINT UNSIGNED NOT NULL DEFAULT 1,
  ascensor       BOOLEAN NOT NULL DEFAULT FALSE,
  garaje         BOOLEAN NOT NULL DEFAULT FALSE,
  terraza        BOOLEAN NOT NULL DEFAULT FALSE,
  piscina        BOOLEAN NOT NULL DEFAULT FALSE,
  energia        CHAR(1) NULL,                        -- certificado energético A..G
  destacado      BOOLEAN NOT NULL DEFAULT FALSE,      -- sale en la portada
  publicado      BOOLEAN NOT NULL DEFAULT TRUE,       -- si es FALSE solo se ve en el panel
  creado         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_inmuebles_zona FOREIGN KEY (zona_id) REFERENCES zonas(id),
  INDEX idx_busqueda (publicado, operacion, tipo, zona_id, precio)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 3. Fotos de cada inmueble
--    «ruta» puede ser una URL (https://...) o el nombre de un
--    archivo subido desde el panel (se guarda en /uploads).
-- ---------------------------------------------------------
CREATE TABLE fotos (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  inmueble_id INT UNSIGNED NOT NULL,
  ruta        VARCHAR(255) NOT NULL,
  alt         VARCHAR(150) NOT NULL DEFAULT '',
  orden       TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT fk_fotos_inmueble FOREIGN KEY (inmueble_id)
    REFERENCES inmuebles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. Mensajes del formulario de contacto
--    Si el inmueble se borra, el mensaje se queda (sin inmueble).
-- ---------------------------------------------------------
CREATE TABLE mensajes (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  inmueble_id INT UNSIGNED NULL,
  nombre      VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  telefono    VARCHAR(20)  NULL,
  mensaje     TEXT         NOT NULL,
  leido       BOOLEAN      NOT NULL DEFAULT FALSE,
  creado      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mensajes_inmueble FOREIGN KEY (inmueble_id)
    REFERENCES inmuebles(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 5. Usuarios del panel de administración
--    La contraseña NUNCA se guarda tal cual: se guarda su
--    huella con password_hash() de PHP.
-- ---------------------------------------------------------
CREATE TABLE usuarios (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL,
  creado     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
--  DATOS DE EJEMPLO
-- =========================================================

-- Usuario del panel:  admin@llaveazul.test  /  admin1234
-- ¡Cámbiala en cuanto entres si vas a publicar la web!
INSERT INTO usuarios (nombre, email, clave_hash) VALUES
('Administración', 'admin@llaveazul.test', '$2y$10$UdydDcKTdHohsoHSYmpn3u.d6Vd6s/EPYpuGrlEkOVqirrxc9hMsq');

INSERT INTO zonas (id, nombre) VALUES
(1, 'Centro'),
(2, 'Casco Antiguo'),
(3, 'Ensanche'),
(4, 'Paseo Marítimo'),
(5, 'Zona Universitaria'),
(6, 'Las Lomas');

INSERT INTO inmuebles
(id, referencia, titulo, descripcion, operacion, tipo, zona_id, direccion, precio, superficie, habitaciones, banos, ascensor, garaje, terraza, piscina, energia, destacado, publicado) VALUES
(1, 'LA-1001', 'Piso luminoso con balcones en el centro',
 'Piso exterior de tres habitaciones en un edificio clásico rehabilitado. Suelos de madera, techos altos y dos balcones a la calle principal.\nCocina independiente reformada y baño completo con plato de ducha. A dos minutos del metro y de todos los servicios.',
 'venta', 'piso', 1, 'Calle Mayor, 18', 245000, 95, 3, 1, TRUE, FALSE, FALSE, FALSE, 'D', TRUE, TRUE),
(2, 'LA-1002', 'Ático con terraza de 40 m² y vistas',
 'Ático de dos habitaciones con una terraza enorme orientada al sur. Salón con ventanal, cocina abierta y dos baños.\nPlaza de garaje y trastero incluidos en el precio.',
 'venta', 'atico', 3, 'Avenida de la Libertad, 52', 389000, 110, 2, 2, TRUE, TRUE, TRUE, FALSE, 'B', TRUE, TRUE),
(3, 'LA-1003', 'Estudio reformado junto a la universidad',
 'Estudio práctico y recién reformado, ideal para estudiantes o como inversión. Amueblado, con cocina equipada y aire acondicionado.',
 'alquiler', 'estudio', 5, 'Calle de los Libros, 7', 620, 38, 0, 1, TRUE, FALSE, FALSE, FALSE, 'C', FALSE, TRUE),
(4, 'LA-1004', 'Casa de pueblo en el casco antiguo',
 'Casa de dos plantas con patio interior, vigas de madera vistas y muros de piedra. Tres habitaciones y dos baños.\nNecesita alguna actualización, pero tiene muchísimo encanto.',
 'venta', 'casa', 2, 'Calle del Pozo, 3', 198000, 140, 3, 2, FALSE, FALSE, TRUE, FALSE, 'F', FALSE, TRUE),
(5, 'LA-1005', 'Chalet con piscina y jardín en Las Lomas',
 'Chalet independiente en parcela de 600 m² con jardín, piscina y barbacoa. Cuatro habitaciones (una en planta baja), tres baños y garaje para dos coches.\nZona tranquila a 10 minutos del centro en coche.',
 'venta', 'chalet', 6, 'Camino de las Lomas, 21', 525000, 230, 4, 3, FALSE, TRUE, TRUE, TRUE, 'C', TRUE, TRUE),
(6, 'LA-1006', 'Piso familiar frente al mar',
 'Primera línea de playa. Tres habitaciones, dos baños y terraza acristalada con vistas al mar. Urbanización con piscina comunitaria.',
 'alquiler', 'piso', 4, 'Paseo Marítimo, 104', 1350, 105, 3, 2, TRUE, TRUE, TRUE, TRUE, 'C', TRUE, TRUE),
(7, 'LA-1007', 'Local comercial a pie de calle',
 'Local diáfano con escaparate de 8 metros en una calle muy transitada. Baño, salida de humos y persiana automática.',
 'alquiler', 'local', 1, 'Calle del Comercio, 9', 1100, 120, 0, 1, FALSE, FALSE, FALSE, FALSE, NULL, FALSE, TRUE),
(8, 'LA-1008', 'Oficina moderna con 4 despachos',
 'Oficina en edificio empresarial con recepción, cuatro despachos, sala de reuniones y office. Fibra óptica y climatización.',
 'alquiler', 'oficina', 3, 'Plaza de la Industria, 2', 1600, 140, 0, 2, TRUE, TRUE, FALSE, FALSE, 'B', FALSE, TRUE),
(9, 'LA-1009', 'Piso para entrar a vivir en el Ensanche',
 'Dos habitaciones, salón comedor y cocina office. Totalmente reformado hace dos años, con ventanas nuevas y calefacción individual.',
 'venta', 'piso', 3, 'Calle Gran Vía, 61', 178000, 72, 2, 1, TRUE, FALSE, FALSE, FALSE, 'E', FALSE, TRUE),
(10, 'LA-1010', 'Ático dúplex en el casco antiguo',
 'Ático de dos alturas con vigas vistas, dos terrazas y vistas a la catedral. Dos habitaciones y dos baños.',
 'alquiler', 'atico', 2, 'Plaza de la Catedral, 5', 980, 85, 2, 2, FALSE, FALSE, TRUE, FALSE, 'E', FALSE, TRUE),
(11, 'LA-1011', 'Piso de 4 habitaciones cerca de la universidad',
 'Piso amplio de cuatro habitaciones, perfecto para familias o para compartir. Dos baños, cocina grande con tendedero y calefacción central.',
 'venta', 'piso', 5, 'Avenida del Campus, 14', 215000, 118, 4, 2, TRUE, TRUE, FALSE, FALSE, 'D', FALSE, TRUE),
(12, 'LA-1012', 'Casa adosada con jardín (en preparación)',
 'Este inmueble está sin publicar: solo se ve en el panel de administración. Sirve para probar la casilla «Publicado».',
 'venta', 'casa', 6, 'Calle de los Pinos, 8', 299000, 160, 3, 2, FALSE, TRUE, TRUE, FALSE, 'C', FALSE, FALSE);

-- Fotos de muestra de picsum.photos (cambian según la «seed»)
INSERT INTO fotos (inmueble_id, ruta, alt, orden) VALUES
(1,  'https://picsum.photos/seed/la1001a/1200/800', 'Salón con balcones a la calle', 1),
(1,  'https://picsum.photos/seed/la1001b/1200/800', 'Cocina reformada', 2),
(1,  'https://picsum.photos/seed/la1001c/1200/800', 'Dormitorio principal', 3),
(2,  'https://picsum.photos/seed/la1002a/1200/800', 'Terraza del ático', 1),
(2,  'https://picsum.photos/seed/la1002b/1200/800', 'Salón con ventanal', 2),
(2,  'https://picsum.photos/seed/la1002c/1200/800', 'Vistas desde la terraza', 3),
(3,  'https://picsum.photos/seed/la1003a/1200/800', 'Estudio amueblado', 1),
(3,  'https://picsum.photos/seed/la1003b/1200/800', 'Cocina del estudio', 2),
(4,  'https://picsum.photos/seed/la1004a/1200/800', 'Fachada de piedra', 1),
(4,  'https://picsum.photos/seed/la1004b/1200/800', 'Patio interior', 2),
(4,  'https://picsum.photos/seed/la1004c/1200/800', 'Salón con vigas de madera', 3),
(5,  'https://picsum.photos/seed/la1005a/1200/800', 'Piscina y jardín', 1),
(5,  'https://picsum.photos/seed/la1005b/1200/800', 'Fachada del chalet', 2),
(5,  'https://picsum.photos/seed/la1005c/1200/800', 'Salón con chimenea', 3),
(5,  'https://picsum.photos/seed/la1005d/1200/800', 'Dormitorio en planta alta', 4),
(6,  'https://picsum.photos/seed/la1006a/1200/800', 'Vistas al mar desde la terraza', 1),
(6,  'https://picsum.photos/seed/la1006b/1200/800', 'Salón comedor', 2),
(7,  'https://picsum.photos/seed/la1007a/1200/800', 'Escaparate del local', 1),
(7,  'https://picsum.photos/seed/la1007b/1200/800', 'Interior diáfano', 2),
(8,  'https://picsum.photos/seed/la1008a/1200/800', 'Sala de reuniones', 1),
(8,  'https://picsum.photos/seed/la1008b/1200/800', 'Zona de despachos', 2),
(9,  'https://picsum.photos/seed/la1009a/1200/800', 'Salón comedor reformado', 1),
(9,  'https://picsum.photos/seed/la1009b/1200/800', 'Cocina office', 2),
(10, 'https://picsum.photos/seed/la1010a/1200/800', 'Terraza con vistas a la catedral', 1),
(10, 'https://picsum.photos/seed/la1010b/1200/800', 'Salón abuhardillado', 2),
(11, 'https://picsum.photos/seed/la1011a/1200/800', 'Salón amplio', 1),
(11, 'https://picsum.photos/seed/la1011b/1200/800', 'Cocina con tendedero', 2),
(12, 'https://picsum.photos/seed/la1012a/1200/800', 'Jardín de la casa adosada', 1);

-- Un par de mensajes para que el panel no salga vacío
INSERT INTO mensajes (inmueble_id, nombre, email, telefono, mensaje, leido) VALUES
(2, 'Lucía Martín', 'lucia@ejemplo.test', '600111222', 'Hola, ¿se puede visitar el ático este sábado por la mañana?', FALSE),
(NULL, 'Andrés Gil', 'andres@ejemplo.test', NULL, 'Quiero vender mi piso en el Ensanche. ¿Me podéis hacer una valoración?', TRUE);
